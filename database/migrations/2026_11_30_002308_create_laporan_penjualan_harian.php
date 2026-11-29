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
        Schema::create('laporan_penjualan_harian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_menu')->constrained('menu')->onDelete('cascade');
            $table->date('tgl_laporan_penjualan');
            $table->integer('jumlah_terjual')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_penjualan_harian');
    }
};
