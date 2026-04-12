<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function index()
    {
        return view('auth.login');
    }

    // Proses pengecekan akun
    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // Ambil user yang baru saja login
        $user = Auth::user();

        // Cek Role (Pastikan kolom di database namanya 'role')
        if ($user->role == 'admin' || $user->role == 'petugas') {
            return redirect()->intended('/panel/dashboard'); // URL khusus Admin/Petugas
        }

        // Jika bukan admin/petugas, lempar ke halaman user biasa
        return redirect()->intended('/'); 
    }

    return back()->with('loginError', 'Email atau Password salah!');
}

    // Proses keluar
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
