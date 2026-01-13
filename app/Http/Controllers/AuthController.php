<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. TAMPILKAN FORM LOGIN ADMIN
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // 2. PROSES LOGIN
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba Login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            // Kalau sukses, lempar ke Dashboard
            return redirect()->intended('admin');
        }

        // Kalau gagal
        return back()->withErrors([
            'email' => 'Email atau Password salah!',
        ]);
    }

    // 3. LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }
}