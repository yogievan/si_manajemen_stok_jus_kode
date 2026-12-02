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
        Schema::create('detail_laporan_stok_opname', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_laporan_stok_opname')->constrained('laporan_stok_opname')->onDelete('cascade');
            $table->foreignId('id_inventori')->constrained('inventori')->onDelete('cascade');
            $table->decimal('bahan_utuh', 11, 3);
            $table->decimal('bahan_sisa', 11, 3);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_laporan_stok_opname');
    }
};
