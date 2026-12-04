<?php

namespace App\Http\Controllers;

use App\Models\Pemeliharaan;
use App\Models\Barang;
use Illuminate\Http\Request;

class PemeliharaanController extends Controller
{
    public function index()
    {
        $pemeliharaans = Pemeliharaan::with('barang')->latest()->get();
        return view('admin.pemeliharaan.index', compact('pemeliharaans'));
    }

    public function create()
    {
        // Hanya tampilkan barang yang butuh perbaikan
        $barangs = Barang::whereIn('kondisi', ['Rusak Ringan', 'Rusak Berat'])->orWhere('status', 'Dalam Pemeliharaan')->get();
        return view('admin.pemeliharaan.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'tanggal' => 'required|date',
            'jenis_kerusakan' => 'required',
        ]);

        $data = $request->all();
        $data['status'] = 'Proses';
        $data['biaya'] = $request->biaya ?? 0;

        Pemeliharaan::create($data);

        // Ubah status barang menjadi dalam pemeliharaan
        $barang = Barang::find($request->barang_id);
        $barang->update(['status' => 'Dalam Pemeliharaan']);

        return redirect()->route('admin.pemeliharaan.index')->with('success', 'Data pemeliharaan berhasil ditambahkan.');
    }
}