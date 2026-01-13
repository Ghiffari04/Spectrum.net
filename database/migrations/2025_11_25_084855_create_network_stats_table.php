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
        Schema::create('network_stats', function (Blueprint $table) {
            $table->id();
            $table->integer('active_users');    // Jumlah user aktif saat itu
            $table->float('traffic_usage_mb');  // Penggunaan data (MB)
            $table->integer('duration_total');  // Total durasi pemakaian semua user
            $table->timestamps();               // Waktu pencatatan statistik
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('network_stats');
    }
};
