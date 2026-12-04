<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Arsip;
use App\Models\Klasifikasi;

class LaporanController extends Controller
{
    // 1. Halaman Utama Laporan (Dengan Filter)
    public function index(Request $request)
    {
        $query = Arsip::with(['klasifikasi', 'lokasi']);

        // Filter berdasarkan tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        }

        // Filter berdasarkan klasifikasi
        if ($request->filled('klasifikasi_id')) {
            $query->where('klasifikasi_id', $request->klasifikasi_id);
        }

        $arsips = $query->latest()->get();
        $klasifikasis = Klasifikasi::all();

        return view('laporan.index', compact('arsips', 'klasifikasis'));
    }

    // 2. Halaman Cetak (Tampilan Bersih tanpa Sidebar)
    public function cetak(Request $request)
    {
        $query = Arsip::with(['klasifikasi', 'lokasi']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        }

        if ($request->filled('klasifikasi_id')) {
            $query->where('klasifikasi_id', $request->klasifikasi_id);
        }

        $arsips = $query->latest()->get();
        
        return view('laporan.cetak', compact('arsips'));
    }
}