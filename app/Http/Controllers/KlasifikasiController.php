<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Klasifikasi;
use App\Models\LokasiPenyimpanan;

class KlasifikasiController extends Controller
{
    public function index()
    {
        // Ambil data Lokasi beserta relasi Klasifikasinya
        $lokasis = LokasiPenyimpanan::with('klasifikasi')->get();
        
        // Ambil data Klasifikasi untuk dropdown form
        $klasifikasis = Klasifikasi::all();
        
        return view('admin.klasifikasi', compact('lokasis', 'klasifikasis'));
    }

    public function store(Request $request)
    {
        $request->validate(['kode' => 'required', 'nama' => 'required']);
        Klasifikasi::create($request->all());
        return redirect()->back()->with('success', 'Klasifikasi berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['kode' => 'required', 'nama' => 'required']);
        Klasifikasi::findOrFail($id)->update($request->all());
        return redirect()->back()->with('success', 'Klasifikasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Klasifikasi::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Klasifikasi berhasil dihapus!');
    }
}