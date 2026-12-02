<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class laporanPenjualanHarianDetail extends Model
{
    protected $table = 'detail_laporan_penjualan_harian';

    protected $fillable = [
        'id_laporan_penjualan',
        'id_menu',
        'jumlah_terjual',
    ];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(menu::class, 'id_menu', 'id');
    }
}
