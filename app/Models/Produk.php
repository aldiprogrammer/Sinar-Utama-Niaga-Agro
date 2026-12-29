<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'kode_produk',
    'tanggal_masuk',
    'nama_produk',
    'satuan',
    'id_kategori',
    'stok',
    'harga_beli',
    'harga_jual',
])]
class Produk extends Model
{
    /**
     * Kategori dari produk ini.
     *
     * @return BelongsTo<Kategori, $this>
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }
}
