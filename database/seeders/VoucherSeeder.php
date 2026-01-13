<?php

namespace Database\Seeders;

use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VoucherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample data untuk demonstrasi user markers dengan warna berbeda
        $sampleUsers = [
            // Dusun Lawen
            ['username' => 'Budi Santoso', 'region' => 'Dusun Lawen', 'duration' => 24],
            ['username' => 'Siti Aminah', 'region' => 'Dusun Lawen', 'duration' => 12],
            ['username' => 'Ahmad Fauzi', 'region' => 'Dusun Lawen', 'duration' => 48],

            // Dusun Kendilwesi
            ['username' => 'Dewi Lestari', 'region' => 'Dusun Kendilwesi', 'duration' => 24],
            ['username' => 'Eko Prasetyo', 'region' => 'Dusun Kendilwesi', 'duration' => 12],
            ['username' => 'Fitri Handayani', 'region' => 'Dusun Kendilwesi', 'duration' => 24],

            // Dusun Lengsar
            ['username' => 'Gunawan', 'region' => 'Dusun Lengsar', 'duration' => 48],
            ['username' => 'Hesti Wulandari', 'region' => 'Dusun Lengsar', 'duration' => 24],
            ['username' => 'Indra Kusuma', 'region' => 'Dusun Lengsar', 'duration' => 12],

            // Dusun Jambu Mangli
            ['username' => 'Joko Widodo', 'region' => 'Dusun Jambu Mangli', 'duration' => 24],
            ['username' => 'Kartika Sari', 'region' => 'Dusun Jambu Mangli', 'duration' => 48],
            ['username' => 'Lukman Hakim', 'region' => 'Dusun Jambu Mangli', 'duration' => 12],
            ['username' => 'Maya Sari', 'region' => 'Dusun Jambu Mangli', 'duration' => 24],

            // Dusun Pagiranja
            ['username' => 'Nur Hidayah', 'region' => 'Dusun Pagiranja', 'duration' => 24],
            ['username' => 'Omar Abdullah', 'region' => 'Dusun Pagiranja', 'duration' => 12],
            ['username' => 'Putri Ayu', 'region' => 'Dusun Pagiranja', 'duration' => 48],
            ['username' => 'Qori Maulana', 'region' => 'Dusun Pagiranja', 'duration' => 24],
        ];

        foreach ($sampleUsers as $user) {
            Voucher::create([
                'code' => 'WIFI-' . strtoupper(Str::random(5)),
                'username' => $user['username'],
                'region' => $user['region'],
                'duration' => $user['duration'],
                'bandwidth' => rand(1, 5), // Random bandwidth 1-5 Mbps
                'status' => 'used',
                'login_at' => now()->subHours(rand(1, 5)), // Login 1-5 jam yang lalu
            ]);
        }

        // Tambahkan beberapa voucher yang belum digunakan
        for ($i = 0; $i < 10; $i++) {
            Voucher::create([
                'code' => 'WIFI-' . strtoupper(Str::random(5)),
                'duration' => [12, 24, 48][rand(0, 2)],
                'bandwidth' => rand(1, 5),
                'status' => 'active',
            ]);
        }
    }
}
