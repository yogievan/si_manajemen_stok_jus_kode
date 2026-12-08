<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventori', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->foreignId('id_kategori')->references('id')->on('kategori')->onDelete('cascade');
            $table->foreignId('id_uom')->references('id')->on('unit_of_measurement')->onDelete('cascade');
            $table->decimal('qty_by_uom', 11, 3)->nullable();
            $table->integer('lead_time')->nullable();
            $table->decimal('stok', 11, 3)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventori');
    }
};
