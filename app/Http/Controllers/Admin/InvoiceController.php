<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Ekspedisi;
use App\Models\Invoice;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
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
            ->with(['customer', 'ekspedisi', 'items'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('kode_invoice', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($query) => $query->where('nama', 'like', "%{$search}%"))
                        ->orWhereHas('ekspedisi', fn ($query) => $query->where('nama_ekspedisi', 'like', "%{$search}%"));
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
                'id_ekspedisi' => '',
                'tanggal' => now()->toDateString(),
                'status_pembayaran' => 'Lunas',
                'termin' => 'Cash',
                'due_date' => null,
                'items' => [
                    ['id_produk' => '', 'qty' => '1'],
                ],
            ],
            'customers' => Customer::orderBy('nama')->get(),
            'ekspedisis' => Ekspedisi::orderBy('nama_ekspedisi')->get(),
            'produks' => Produk::with('kategori')->orderBy('nama_produk')->get(),
        ]);
    }

    /**
     * Simpan invoice beserta daftar item produknya.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());

        if ($validated['status_pembayaran'] === 'Hutang') {
            $validated['termin'] = '30 Hari';
            $validated['due_date'] = Carbon::parse($validated['tanggal'])->addDays(30)->toDateString();
        } else {
            if (! in_array($validated['termin'], ['Cash', 'Transfer'], true)) {
                throw ValidationException::withMessages([
                    'termin' => 'Termin untuk pembayaran lunas harus Cash atau Transfer.',
                ]);
            }

            $validated['due_date'] = null;
        }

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
                'id_ekspedisi' => isset($validated['id_ekspedisi']) ? (string) $validated['id_ekspedisi'] : null,
                'total_harga' => (string) $items->sum(fn (array $item): int => (int) $item['total_harga']),
                'tanggal' => $validated['tanggal'],
                'status_pembayaran' => $validated['status_pembayaran'],
                'termin' => $validated['termin'],
                'due_date' => $validated['due_date'],
            ]);

            $invoice->items()->createMany($items->all());

            return $invoice;
        });

        $invoice->load(['customer', 'ekspedisi', 'items']);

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
        $invoice->load(['customer', 'ekspedisi', 'items']);

        return response()->json(['invoice' => $invoice]);
    }

    /**
     * Halaman cetak invoice (format kertas dot matrix Epson 21cm x 14cm).
     */
    public function cetak(Invoice $invoice): View
    {
        $invoice->load(['customer', 'ekspedisi', 'items.produk']);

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
            'id_ekspedisi' => ['nullable', Rule::exists('ekspedisis', 'id')],
            'tanggal' => ['required', 'date'],
            'status_pembayaran' => ['required', Rule::in(['Lunas', 'Hutang'])],
            'termin' => ['required', 'string', 'max:50'],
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
