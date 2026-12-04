<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Arsip;
use App\Models\ArsipFile;
use App\Models\Klasifikasi;
use App\Models\LokasiPenyimpanan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ArsipExport;
use App\Imports\ArsipImport;

class ArsipController extends Controller
{
    private const MIMES = 'pdf,doc,docx,xls,xlsx,jpg,jpeg,png,webp,mp4,mov,avi,mkv,webm';
    private const MAX_KB = 204800; // 200 MB

    public function index(Request $request)
    {
        $jenis = $request->get('jenis', 'dokumen'); // Default ke dokumen

        $topIdsQuery = Arsip::latest();
        
        if ($jenis) {
            if ($jenis === 'dokumen') {
                // Tampilkan yang punya file dokumen ATAU data lama yang belum punya file sama sekali
                $topIdsQuery->where(function($query) {
                    $query->whereHas('files', function($q) {
                        $q->where('jenis', 'dokumen');
                    })->orDoesntHave('files');
                });
            } else {
                // Untuk foto & video, hanya tampilkan yang punya file tersebut
                $topIdsQuery->whereHas('files', function($q) use ($jenis) {
                    $q->where('jenis', $jenis);
                });
            }
        }
        
        $topIds = $topIdsQuery->take(30)->pluck('id');
        
        $arsips = Arsip::with(['klasifikasi', 'lokasi', 'files'])
            ->whereIn('id', $topIds)
            ->latest()
            ->paginate(5); 
            
        return view('admin.arsip.index', compact('arsips', 'jenis'));
    }

    public function create()
    {
        $klasifikasis = Klasifikasi::all();
        $lokasis = LokasiPenyimpanan::all();
        return view('admin.arsip.create', compact('klasifikasis', 'lokasis'));
    }

    private function simpanFiles(Arsip $arsip, array $files): void
    {
        if (!File::exists(public_path('arsip'))) {
            File::makeDirectory(public_path('arsip'), 0755, true);
        }

        foreach ($files as $file) {
            $namaFile = time() . '_' . uniqid() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $jenis = ArsipFile::deteksiJenis($file);
            $ukuran = $file->getSize();
            $mime = $file->getMimeType();
            
            $file->move(public_path('arsip'), $namaFile);

            $arsip->files()->create([
                'jenis'     => $jenis,
                'nama_file' => $namaFile,
                'nama_asli' => $file->getClientOriginalName(),
                'mime'      => $mime,
                'ukuran'    => $ukuran,
            ]);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_arsip'    => 'required',
            'nomor_arsip'    => 'required',
            'klasifikasi_id' => 'required',
            'lokasi_id'      => 'required',
            'files'          => 'required|array|min:1',
            'files.*'        => 'file|mimes:' . self::MIMES . '|max:' . self::MAX_KB,
        ]);

        $data = $request->except(['files', 'status_verifikasi', 'diverifikasi_oleh', 'diverifikasi_at']);
        $data['user_id'] = Auth::id();
        $data['status_verifikasi'] = 'menunggu';
        $data['status_sikd'] = $request->input('status_sikd', 'belum');

        $arsip = Arsip::create($data);
        $this->simpanFiles($arsip, $request->file('files'));

        if (Auth::user()->role === 'pengguna') {
            return redirect()->route('pengguna.arsip')->with('success', 'Arsip berhasil diunggah! Menunggu verifikasi admin.');
        }
        return redirect()->route('admin.arsip')->with('success', 'Arsip berhasil diunggah!');
    }

    public function edit($id)
    {
        $arsip = Arsip::with('files')->findOrFail($id);
        $klasifikasis = Klasifikasi::all();
        $lokasis = LokasiPenyimpanan::all();
        return view('admin.arsip.edit', compact('arsip', 'klasifikasis', 'lokasis'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_arsip'    => 'required',
            'nomor_arsip'    => 'required',
            'klasifikasi_id' => 'required',
            'lokasi_id'      => 'required',
            'files.*'        => 'file|mimes:' . self::MIMES . '|max:' . self::MAX_KB,
        ]);

        $arsip = Arsip::findOrFail($id);
        $data = $request->except(['files', 'status_verifikasi', 'diverifikasi_oleh', 'diverifikasi_at', 'status_sikd', 'nomor_sikd', 'link_sikd', 'tgl_sikd']);
        $arsip->update($data);

        if ($request->hasFile('files')) {
            $this->simpanFiles($arsip, $request->file('files'));
        }

        return redirect()->route('admin.arsip')->with('success', 'Arsip berhasil diperbarui!');
    }

    public function verifikasi($id)
    {
        $arsip = Arsip::findOrFail($id);
        $arsip->update([
            'status_verifikasi' => 'terverifikasi',
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_at'   => now(),
        ]);

        return redirect()->back()->with('success', 'Arsip berhasil diverifikasi!');
    }

    public function destroyFile($id)
    {
        $f = ArsipFile::findOrFail($id);
        if (File::exists(public_path('arsip/' . $f->nama_file))) {
            File::delete(public_path('arsip/' . $f->nama_file));
        }
        $f->delete();
        return back()->with('success', 'File berhasil dihapus.');
    }

    public function destroy($id)
    {
        $arsip = Arsip::with('files')->findOrFail($id);
        foreach ($arsip->files as $f) {
            if (File::exists(public_path('arsip/' . $f->nama_file))) {
                File::delete(public_path('arsip/' . $f->nama_file));
            }
        }
        $arsip->delete();
        return redirect()->route('admin.arsip')->with('success', 'Arsip berhasil dihapus!');
    }

    public function search(Request $request)
    {
        $keyword = $request->get('keyword');
        $jenis = $request->get('jenis', 'dokumen');

        $topIdsQuery = Arsip::where(function ($q) use ($keyword) {
                $q->where('judul_arsip', 'like', '%' . $keyword . '%')
                  ->orWhere('nomor_arsip', 'like', '%' . $keyword . '%');
            })
            ->latest();

        if ($jenis) {
            if ($jenis === 'dokumen') {
                $topIdsQuery->where(function($query) {
                    $query->whereHas('files', function($q) {
                        $q->where('jenis', 'dokumen');
                    })->orDoesntHave('files');
                });
            } else {
                $topIdsQuery->whereHas('files', function($q) use ($jenis) {
                    $q->where('jenis', $jenis);
                });
            }
        }

        $topIds = $topIdsQuery->take(30)->pluck('id');

        $arsips = Arsip::with(['klasifikasi', 'lokasi', 'files'])
            ->whereIn('id', $topIds)
            ->latest()
            ->paginate(5)->withQueryString();
            
        return view('admin.arsip.index', compact('arsips', 'jenis'));
    }

    public function show($id)
    {
        $arsip = Arsip::with(['klasifikasi', 'lokasi', 'files', 'verifikator'])->findOrFail($id);
        return view('admin.arsip.show', compact('arsip'));
    }

    public function importExportPage() { return view('admin.import_export'); }
    public function export_excel() { return Excel::download(new ArsipExport, 'data-arsip-' . date('Y-m-d') . '.xlsx'); }
    public function import_excel(Request $request)
    {
        $request->validate(['file_excel' => 'required|mimes:xlsx,xls,csv|max:10240']);
        try {
            Excel::import(new ArsipImport, $request->file('file_excel'));
            return redirect()->back()->with('success', 'Data berhasil diimpor!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function cetak_pdf()
    {
        $arsips = Arsip::with(['klasifikasi', 'lokasi'])->latest()->get();
        return view('admin.arsip.cetak_pdf', compact('arsips'));
    }
}