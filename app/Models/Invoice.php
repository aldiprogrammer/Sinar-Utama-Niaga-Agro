<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode_invoice', 'id_customer', 'id_ekspedisi', 'total_harga', 'ppn', 'tanggal', 'status_pembayaran', 'termin', 'due_date'])]
class Invoice extends Model
{
    /**
     * Customer dari invoice ini.
     *
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'id_customer');
    }

    /**
     * Ekspedisi pengiriman invoice ini.
     *
     * @return BelongsTo<Ekspedisi, $this>
     */
    public function ekspedisi(): BelongsTo
    {
        return $this->belongsTo(Ekspedisi::class, 'id_ekspedisi');
    }

    /**
     * Daftar item produk pada invoice ini.
     *
     * @return HasMany<ListInvoice, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(ListInvoice::class, 'kode_invoice', 'kode_invoice');
    }
}
