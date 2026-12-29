<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    /**
     * Data ringkasan dashboard admin.
     */
    public function index(): JsonResponse
    {
        $produks = Produk::query()->with('kategori')->latest()->get();

        return response()->json([
            'stats' => [
                'total_produk' => $produks->count(),
                'total_kategori' => Kategori::count(),
                'total_customer' => Customer::count(),
                'total_invoice' => Invoice::count(),
                'total_stok' => $produks->sum(fn (Produk $produk): int => (int) $produk->stok),
                'nilai_stok' => $produks->sum(fn (Produk $produk): int => (int) $produk->stok * (int) $produk->harga_beli),
            ],
            'produk_terbaru' => $produks->take(5)->values(),
            'produk_stok_rendah' => $produks
                ->filter(fn (Produk $produk): bool => (int) $produk->stok <= 10)
                ->sortBy(fn (Produk $produk): int => (int) $produk->stok)
                ->take(5)
                ->values(),
            'customer_terbaru' => Customer::latest()->take(5)->get(),
        ]);
    }
}
