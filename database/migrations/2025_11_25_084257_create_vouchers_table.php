<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. TABEL VOUCHERS
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('username')->nullable();
            
            // Perhatikan nama kolom ini saya sesuaikan dengan Controller:
            $table->integer('duration'); // BUKAN duration_minutes
            $table->string('bandwidth'); // BUKAN bandwidth_limit
            
            $table->enum('status', ['active', 'used', 'expired'])->default('active');
            $table->timestamp('login_at')->nullable();
            $table->timestamps();
        });

        // 2. TABEL TRAFFIC LOGS (Opsional jika ditaruh di file ini)
        // Cek dulu: Kalau kamu sudah punya file migrasi lain bernama 'create_network_stats',
        // hapus blok Schema::create('traffic_logs'...) di bawah ini supaya tidak dobel.
        if (!Schema::hasTable('traffic_logs')) {
            Schema::create('traffic_logs', function (Blueprint $table) {
                $table->id();
                $table->integer('active_users');
                $table->float('total_traffic_mb');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('traffic_logs');
    }
};