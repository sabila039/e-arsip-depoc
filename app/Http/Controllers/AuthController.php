<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Deteksi Role berdasarkan email
            $email = Auth::user()->email;
            
            if ($email === 'admin@earsip.com') {
                return redirect()->route('admin.dashboard');
            } elseif ($email === 'pimpinan@earsip.com') {
                return redirect()->route('pimpinan.dashboard');
            } elseif ($email === 'pegawai@earsip.com') { // <-- TAMBAHAN UNTUK PENGGUNA
                return redirect()->route('pengguna.dashboard');
            }
            
            return redirect('/'); // Default fallback
        }

        return back()->withErrors([
            'email' => 'Email atau Password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}