<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class laporanStokOpname extends Model
{
    protected $table = 'laporan_stok_opname';

    protected $fillable = [
        'tgl_laporan_stok_opname',
        'status',
    ];
}
