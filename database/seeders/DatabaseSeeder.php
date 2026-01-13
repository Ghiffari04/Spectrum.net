<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'admin123',
            'email' => 'admin@wifi.com',
            'password' => bcrypt('password123'),
        ]);

        // Seed vouchers dengan sample data
        $this->call(VoucherSeeder::class);
    }
}
