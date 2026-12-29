<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'kode_invoice',
    'id_produk',
    'id_customer',
    'nama_produk',
    'qty',
    'harga',
    'total_harga',
    'tanggal',
])]
class ListInvoice extends Model
{
    /**
     * Produk dari item invoice ini.
     *
     * @return BelongsTo<Produk, $this>
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
