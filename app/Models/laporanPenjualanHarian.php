<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class laporanPenjualanHarian extends Model
{
    protected $table = 'laporan_penjualan_harian';

        protected $fillable = [
            'id_menu',
            'tgl_laporan_penjualan',
            'jumlah_terjual'
        ];
}
