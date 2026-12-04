<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $q = Arsip::with(['klasifikasi', 'files', 'verifikator'])->latest();
        if ($status) {
            $q->where('status_verifikasi', $status);
        }
        if ($request->get('sikd')) {
            $q->where('status_sikd', $request->get('sikd'));
        }
        $arsips = $q->paginate(10)->withQueryString();

        $ringkasan = [
            'menunggu'      => Arsip::where('status_verifikasi', 'menunggu')->count(),
            'terverifikasi' => Arsip::where('status_verifikasi', 'terverifikasi')->count(),
            'ditolak'       => Arsip::where('status_verifikasi', 'ditolak')->count(),
            'belum_sikd'    => Arsip::where('status_sikd', 'belum')->count(),
        ];
        return view('admin.verifikasi.index', compact('arsips', 'ringkasan', 'status'));
    }

    // Tahap 1: catat data SIKD
    public function updateSikd(Request $request, $id)
    {
        $request->validate([
            'nomor_sikd' => 'required|string|max:100',
            'link_sikd'  => 'nullable|string|max:255',
            'tgl_sikd'   => 'required|date',
        ]);
        $arsip = Arsip::findOrFail($id);
        $arsip->update([
            'status_sikd'       => 'sudah',
            'nomor_sikd'        => $request->nomor_sikd,
            'link_sikd'         => $request->link_sikd,
            'tgl_sikd'          => $request->tgl_sikd,
            'status_verifikasi' => 'menunggu',
        ]);
        return back()->with('success', 'Data SIKD tersimpan. Silakan verifikasi.');
    }

    // Tahap 2: verifikasi di aplikasi ini
    public function proses(Request $request, $id)
    {
        $request->validate([
            'aksi'    => 'required|in:terverifikasi,ditolak',
            'catatan' => 'nullable|string|max:500',
        ]);
        $arsip = Arsip::withCount('files')->findOrFail($id);

        if ($request->aksi === 'terverifikasi') {
            if ($arsip->status_sikd !== 'sudah') {
                return back()->with('error', 'Arsip belum tercatat di SIKD (Tahap 1).');
            }
            if ($arsip->files_count < 1) {
                return back()->with('error', 'Arsip belum memiliki file di aplikasi ini (Tahap 2).');
            }
        } elseif (!$request->filled('catatan')) {
            return back()->with('error', 'Isi catatan alasan penolakan.');
        }

        $arsip->update([
            'status_verifikasi'  => $request->aksi,
            'diverifikasi_oleh'  => Auth::id(),
            'diverifikasi_at'    => now(),
            'catatan_verifikasi' => $request->catatan,
        ]);
        return back()->with('success', 'Status verifikasi diperbarui: ' . $request->aksi . '.');
    }
}