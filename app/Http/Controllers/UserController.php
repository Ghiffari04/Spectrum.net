<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Voucher;
use Carbon\Carbon; // Library untuk urusan Waktu/Jam

class UserController extends Controller
{
    // 1. TAMPILKAN HALAMAN LOGIN
    public function loginForm()
    {
        return view('user.login');
    }

    // 2. PROSES LOGIN (CEK KODE)
    public function processLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'code' => 'required',
            'region' => 'required'
        ]);

        // Cek voucher active (Normalize code to uppercase)
        $code = strtoupper($request->code);
        $voucher = Voucher::where('code', $code)->first();

        // 1. Validasi jika voucher tidak ada
        if (!$voucher) {
            return back()->with('error', 'Kode Voucher Tidak Ditemukan!');
        }

        // 2. Validasi jika voucher sudah EXPIRED (PENTING BIAR GAK LOOPING)
        if ($voucher->status == 'expired') {
            return back()->with('error', 'Masa aktif voucher ini sudah habis!');
        }

        // 3. Validasi jika voucher USED tapi username beda (Dipakai orang lain)
        if ($voucher->status == 'used' && $voucher->username != $request->username) {
            return back()->with('error', 'Voucher sedang digunakan orang lain!');
        }

        // 4. PROSES LOGIN (Baru atau Lanjutan)
        // Jika status masih active, kita update jadi used dan set jam sekarang
        if ($voucher->status == 'active') {
            $voucher->update([
                'status' => 'used',
                'username' => $request->username,
                'region' => $request->region,
                // PAKSA WAKTU JAKARTA
                'login_at' => Carbon::now('Asia/Jakarta'),
            ]);
        }

        // Simpan ke session
        session([
            'voucher_code' => $voucher->code,
            'username' => $request->username,
            'region' => $request->region ?? $voucher->region
        ]);

        return redirect()->route('wifi.success');
    }

    // 3. TAMPILKAN HALAMAN SUKSES
    public function successPage()
    {
        if (!session()->has('voucher_code')) {
            return redirect()->route('wifi.login');
        }

        $voucher = Voucher::where('code', session('voucher_code'))->first();

        // Validasi tambahan biar ga error
        if (!$voucher || !$voucher->login_at) {
            return redirect()->route('wifi.login');
        }

        // Hitung sisa waktu (Pakai Jakarta semua)
        $loginTime = Carbon::parse($voucher->login_at)->timezone('Asia/Jakarta');
        $endTime = $loginTime->copy()->addHours($voucher->duration);
        $now = Carbon::now('Asia/Jakarta');

        $remainingSeconds = $now->diffInSeconds($endTime, false); // false biar bisa minus

        // Jika sisa waktu minus, tendang keluar
        if ($remainingSeconds <= 0) {
            $voucher->update(['status' => 'expired']);
            session()->flush();
            return redirect()->route('wifi.login')->with('error', 'Waktu Habis');
        }

        return view('user.success', compact('voucher', 'remainingSeconds'));
    }
}