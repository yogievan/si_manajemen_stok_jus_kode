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
        Schema::create('inventori', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->foreignId('id_kategori')->references('id')->on('kategori')->onDelete('cascade');
            $table->foreignId('id_uom')->references('id')->on('unit_of_measurement')->onDelete('cascade');
            $table->decimal('qty_by_uom', 11, 2)->nullable();
            $table->decimal('stok', 11, 2)->nullable();
            $table->integer('lead_time')->nullable();
            $table->integer('average_daily_usage')->nullable();
            $table->integer('safety_stock')->nullable();
            $table->integer('reorder_point')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventori');
    }
};
