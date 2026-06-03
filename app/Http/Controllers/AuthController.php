<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login. Jika pengguna sudah login, langsung diarahkan ke dashboard.
    public function showLogin()
    {
        if (Auth::check()) return redirect()->route('dashboard');
        return view('auth.login');
    }

    // Memproses data login dari form.
    public function login(Request $request)
    {
        // Validasi input agar email wajib benar format email, password minimal 6 karakter.
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Coba login dengan email dan password yang dimasukkan.
        if (Auth::attempt($request->only('email', 'password'))) {
            // Buat session baru agar aman dari session fixation.
            $request->session()->regenerate();
            return redirect()->route('dashboard')
                ->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
        }

        // Jika gagal, kembali ke halaman login dengan pesan error.
        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    // Logout pengguna dari sistem.
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
