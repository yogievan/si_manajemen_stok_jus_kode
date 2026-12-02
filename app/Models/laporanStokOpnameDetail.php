<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class laporanStokOpnameDetail extends Model
{
    protected $table = 'detail_laporan_stok_opname';

    protected $fillable = [
        'id_laporan_stok_opname',
        'id_inventori',
        'bahan_utuh',
        'bahan_sisa',
    ];
}
