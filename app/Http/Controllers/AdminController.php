<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Voucher;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // 1. HALAMAN DASHBOARD (Chart & Tabel User)
    public function index()
    {
        $activeUsersList = Voucher::where('status', 'used')->latest('login_at')->get();
        $totalUserLogin = $activeUsersList->count();
        $averageDuration = number_format($activeUsersList->avg('duration'), 1);
        $totalTraffic = $totalUserLogin * 150;

        // Hitung User per Dusun
        $regionStats = [
            'Dusun Lawen' => $activeUsersList->where('region', 'Dusun Lawen')->count(),
            'Dusun Kendilwesi' => $activeUsersList->where('region', 'Dusun Kendilwesi')->count(),
            'Dusun Lengsar' => $activeUsersList->where('region', 'Dusun Lengsar')->count(),
            'Dusun Jambu Mangli' => $activeUsersList->where('region', 'Dusun Jambu Mangli')->count(),
            'Dusun Pagiranja' => $activeUsersList->where('region', 'Dusun Pagiranja')->count(),
        ];

        return view('admin.dashboard', compact('activeUsersList', 'totalUserLogin', 'averageDuration', 'totalTraffic', 'regionStats'));
    }

    // 2. HALAMAN SETTING (Baru)
    public function settings()
    {
        // Menampilkan halaman form setting
        return view('admin.settings');
    }

    // 3. PROSES SIMPAN VOUCHER
    public function storeVoucher(Request $request)
    {
        $randomCode = 'WIFI-' . strtoupper(Str::random(5));

        Voucher::create([
            'code' => $randomCode,
            'duration' => $request->duration,
            'bandwidth' => $request->bandwidth,
            'status' => 'active'
        ]);

        // Redirect kembali ke halaman setting (bukan dashboard)
        return redirect()->route('admin.settings')->with('success', 'Voucher berhasil dibuat: ' . $randomCode);
    }

    // 4. DELETE USER (Non Active)
    public function deleteUser($id)
    {
        $voucher = Voucher::findOrFail($id);

        // Pastikan user sudah expired sebelum dihapus
        if ($voucher->login_at) {
            $loginTime = \Carbon\Carbon::parse($voucher->login_at);
            $expirationTime = $loginTime->copy()->addHours($voucher->duration);
            $isExpired = now()->greaterThan($expirationTime);

            if ($isExpired) {
                $voucher->delete();
                return redirect()->route('admin.dashboard')->with('success', 'User berhasil dihapus');
            }
        }

        return redirect()->route('admin.dashboard')->with('error', 'User masih aktif, tidak dapat dihapus');
    }

    // 5. NETWORK SIMULATOR
    public function simulator()
    {
        return view('admin.simulator');
    }
}