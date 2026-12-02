<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class laporanPenjualanHarian extends Model
{
    protected $table = 'laporan_penjualan_harian';

        protected $fillable = [
            'tgl_laporan_penjualan',
        ];

    public function details()
    {
        return $this->hasMany(laporanPenjualanHarianDetail::class, 'id_laporan_penjualan', 'id');
    }
}
