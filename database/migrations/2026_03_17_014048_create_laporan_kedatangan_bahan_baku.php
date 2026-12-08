<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_kedatangan_bahan_baku', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_request')->references('id')->on('laporan_permintaan_bahan_baku')->onDelete('cascade');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_kedatangan_bahan_baku');
    }
};
