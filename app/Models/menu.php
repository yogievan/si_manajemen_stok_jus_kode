<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class menu extends Model
{
    protected $table = 'menu';

    protected $fillable = [
        'id_kategori',
        'nama_menu',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriMenu::class, 'id_kategori', 'id');
    }
}
