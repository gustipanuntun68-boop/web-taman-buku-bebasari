<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('login');
    }

    // Memproses data login
    public function login(Request $request)
    {
        $akun = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Memeriksa email dan password
        if (Auth::attempt($akun)) {

            // Membuat session baru
            $request->session()->regenerate();

            return redirect()->route('product.index');
        }

        // Jika login gagal
        return back()->withErrors([
            'login_error' => 'Email atau password salah'
        ])->onlyInput('email');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
