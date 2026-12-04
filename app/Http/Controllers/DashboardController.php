<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Arsip;
use App\Models\Klasifikasi;
use App\Models\LokasiPenyimpanan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // ==========================================
    // 1. DASHBOARD ADMIN (Tetap)
    // ==========================================
    public function index()
    {
        $totalArsip = Arsip::count();
        $totalKlasifikasi = Klasifikasi::count();
        $totalDigital = Arsip::whereNotNull('file_arsip')->count();
        $totalFisik = Arsip::whereNull('file_arsip')->count();
        
        $arsips = Arsip::with(['klasifikasi', 'lokasi'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalArsip', 'totalKlasifikasi', 'totalDigital', 'totalFisik', 'arsips'));
    }

    // ==========================================
    // 2. DASHBOARD PIMPINAN (Diperbaiki)
    // ==========================================
    public function pimpinan()
    {
        $totalArsip = Arsip::count();
        $totalKlasifikasi = Klasifikasi::count();
        
        // Variabel yang sebelumnya hilang:
        $totalDigital = Arsip::whereNotNull('file_arsip')->count();
        $totalFisik = Arsip::whereNull('file_arsip')->count();
        
        $arsips = Arsip::with(['klasifikasi', 'lokasi'])->latest()->take(5)->get();
        
        // Kirim semua variabel yang dibutuhkan
        return view('pimpinan.dashboard', compact(
            'totalArsip', 
            'totalKlasifikasi', 
            'totalDigital', 
            'totalFisik', 
            'arsips'
        ));
    }

    // ==========================================
    // 3. DASHBOARD PENGGUNA / PEGAWAI (Diperbaiki)
    // ==========================================
    public function pengguna()
    {
        $totalArsip = Arsip::count();
        $totalKlasifikasi = Klasifikasi::count();
        
        // Variabel yang sebelumnya hilang:
        // Menghitung berapa arsip yang diunggah oleh user yang sedang login
        $arsipSaya = Arsip::where('user_id', Auth::id())->count();
        
        $arsips = Arsip::with(['klasifikasi', 'lokasi'])->latest()->take(5)->get();
        
        // Kirim semua variabel yang dibutuhkan
        return view('pengguna.dashboard', compact(
            'totalArsip', 
            'totalKlasifikasi', 
            'arsipSaya', 
            'arsips'
        ));
    }

    // ==========================================
    // 4. STATISTIK (Tetap)
    // ==========================================
    public function statistik()
    {
        $totalArsip = Arsip::count();
        $totalDigital = Arsip::whereNotNull('file_arsip')->count();
        $totalFisik = Arsip::whereNull('file_arsip')->count();
        
        return view('pimpinan.statistik', compact('totalArsip', 'totalDigital', 'totalFisik'));
    }
}