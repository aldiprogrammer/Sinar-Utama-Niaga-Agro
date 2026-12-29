<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    /**
     * Daftar invoice (JSON, mendukung pencarian kode dan nama customer).
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->trim()->value();

        $invoices = Invoice::query()
            ->with(['customer', 'items'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('kode_invoice', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($query) => $query->where('nama', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json(['invoices' => $invoices]);
    }

    /**
     * Data awal untuk form buat invoice.
     */
    public function create(): JsonResponse
    {
        return response()->json([
            'invoice' => [
                'kode_invoice' => $this->suggestKodeInvoice(),
                'id_customer' => '',
                'tanggal' => now()->toDateString(),
                'items' => [
                    ['id_produk' => '', 'qty' => '1'],
                ],
            ],
            'customers' => Customer::orderBy('nama')->get(),
            'produks' => Produk::with('kategori')->orderBy('nama_produk')->get(),
        ]);
    }

    /**
     * Simpan invoice beserta daftar item produknya.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());

        $invoice = DB::transaction(function () use ($validated): Invoice {
            $items = collect($validated['items'])->map(function (array $item) use ($validated): array {
                $produk = Produk::findOrFail($item['id_produk']);
                $qty = (int) $item['qty'];
                $harga = (int) $produk->harga_jual;

                return [
                    'kode_invoice' => $validated['kode_invoice'],
                    'id_produk' => (string) $produk->id,
                    'id_customer' => (string) $validated['id_customer'],
                    'nama_produk' => $produk->nama_produk,
                    'qty' => (string) $qty,
                    'harga' => (string) $harga,
                    'total_harga' => (string) ($harga * $qty),
                    'tanggal' => $validated['tanggal'],
                ];
            });

            $invoice = Invoice::create([
                'kode_invoice' => $validated['kode_invoice'],
                'id_customer' => (string) $validated['id_customer'],
                'total_harga' => (string) $items->sum(fn (array $item): int => (int) $item['total_harga']),
                'tanggal' => $validated['tanggal'],
            ]);

            $invoice->items()->createMany($items->all());

            return $invoice;
        });

        $invoice->load(['customer', 'items']);

        return response()->json([
            'message' => 'Invoice berhasil dibuat.',
            'invoice' => $invoice,
        ], 201);
    }

    /**
     * Detail invoice beserta item dan customer.
     */
    public function show(Invoice $invoice): JsonResponse
    {
        $invoice->load(['customer', 'items']);

        return response()->json(['invoice' => $invoice]);
    }

    /**
     * Halaman cetak invoice (format kertas dot matrix Epson 21cm x 14cm).
     */
    public function cetak(Invoice $invoice): View
    {
        $invoice->load(['customer', 'items.produk']);

        return view('admin.invoice-print', ['invoice' => $invoice]);
    }

    /**
     * Hapus invoice beserta daftar itemnya.
     */
    public function destroy(Invoice $invoice): JsonResponse
    {
        DB::transaction(function () use ($invoice): void {
            $invoice->items()->delete();
            $invoice->delete();
        });

        return response()->json(['message' => 'Invoice berhasil dihapus.']);
    }

    /**
     * Aturan validasi invoice.
     *
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'kode_invoice' => ['required', 'string', 'max:50', Rule::unique('invoices', 'kode_invoice')],
            'id_customer' => ['required', Rule::exists('customers', 'id')],
            'tanggal' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_produk' => ['required', Rule::exists('produks', 'id')],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * Buat saran kode invoice berikutnya.
     */
    private function suggestKodeInvoice(): string
    {
        $lastInvoice = Invoice::query()
            ->where('kode_invoice', 'like', 'INV-%')
            ->orderByDesc('id')
            ->value('kode_invoice');

        $nextNumber = $lastInvoice
            ? ((int) str_replace('INV-', '', $lastInvoice)) + 1
            : ((int) Invoice::max('id')) + 1;

        return 'INV-'.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
