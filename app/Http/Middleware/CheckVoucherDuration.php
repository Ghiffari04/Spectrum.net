<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Voucher;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\Response;

class CheckVoucherDuration
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('voucher_code')) {
            
            $code = session('voucher_code');
            $voucher = Voucher::where('code', $code)->first();

            if ($voucher && $voucher->status == 'used' && $voucher->login_at) {
                
                // 1. Ambil Waktu Login (Pastikan dianggap Jakarta)
                $loginTime = Carbon::parse($voucher->login_at)->timezone('Asia/Jakarta');
                
                // 2. Hitung Kapan Harus Expired
                $expiredTime = $loginTime->copy()->addHours($voucher->duration);
                
                // 3. Ambil Waktu Sekarang (Jakarta)
                $now = Carbon::now('Asia/Jakarta');

                // DEBUGGING LOG (Bisa dilihat di storage/logs/laravel.log jika masih error)
                // \Log::info("Login: $loginTime | Expired: $expiredTime | Now: $now");

                // 4. Cek Apakah Sekarang > Waktu Expired?
                if ($now->greaterThan($expiredTime)) {
                    
                    // Update jadi expired
                    $voucher->update(['status' => 'expired']);

                    // Hapus Session (Logout)
                    session()->flush(); 
                    
                    // Redirect dengan error
                    return redirect()->route('wifi.login')->with('error', 'Waktu Habis! Silakan beli voucher baru.');
                }
            }
        }

        return $next($request);
    }
}