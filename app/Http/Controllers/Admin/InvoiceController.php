<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Ekspedisi;
use App\Models\Invoice;
use App\Models\ListInvoice;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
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
                'ppn' => null,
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
            $items = $this->buildItems($validated);

            $subtotal = (int) $items->sum(fn (array $item): int => (int) $item['total_harga']);
            $ppnPercent = isset($validated['ppn']) && $validated['ppn'] !== null ? (float) $validated['ppn'] : 0.0;
            $ppnAmount = (int) round($subtotal * $ppnPercent / 100);

            $invoice = Invoice::create([
                'kode_invoice' => $validated['kode_invoice'],
                'id_customer' => (string) $validated['id_customer'],
                'id_ekspedisi' => isset($validated['id_ekspedisi']) ? (string) $validated['id_ekspedisi'] : null,
                'total_harga' => (string) ($subtotal + $ppnAmount),
                'ppn' => $ppnPercent > 0 ? (string) $ppnPercent : null,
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
     * Data awal untuk form edit invoice.
     */
    public function edit(Invoice $invoice): JsonResponse
    {
        $invoice->load(['customer', 'ekspedisi', 'items']);

        return response()->json([
            'invoice' => $invoice,
            'customers' => Customer::orderBy('nama')->get(),
            'ekspedisis' => Ekspedisi::orderBy('nama_ekspedisi')->get(),
            'produks' => Produk::with('kategori')->orderBy('nama_produk')->get(),
        ]);
    }

    /**
     * Perbarui invoice beserta daftar item produknya.
     */
    public function update(Request $request, Invoice $invoice): JsonResponse
    {
        $validated = $request->validate($this->rules($invoice->id));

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

        DB::transaction(function () use ($invoice, $validated): void {
            $items = $this->buildItems($validated);

            $subtotal = (int) $items->sum(fn (array $item): int => (int) $item['total_harga']);
            $ppnPercent = isset($validated['ppn']) && $validated['ppn'] !== null ? (float) $validated['ppn'] : 0.0;
            $ppnAmount = (int) round($subtotal * $ppnPercent / 100);

            $invoice->items()->delete();

            $invoice->update([
                'kode_invoice' => $validated['kode_invoice'],
                'id_customer' => (string) $validated['id_customer'],
                'id_ekspedisi' => isset($validated['id_ekspedisi']) ? (string) $validated['id_ekspedisi'] : null,
                'total_harga' => (string) ($subtotal + $ppnAmount),
                'ppn' => $ppnPercent > 0 ? (string) $ppnPercent : null,
                'tanggal' => $validated['tanggal'],
                'status_pembayaran' => $validated['status_pembayaran'],
                'termin' => $validated['termin'],
                'due_date' => $validated['due_date'],
            ]);

            $invoice->items()->createMany($items->all());
        });

        $invoice->load(['customer', 'ekspedisi', 'items']);

        return response()->json([
            'message' => 'Order berhasil diperbarui.',
            'invoice' => $invoice,
        ]);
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
     * Halaman cetak surat jalan invoice.
     */
    public function cetakSuratJalan(Invoice $invoice): View
    {
        $invoice->load(['customer', 'ekspedisi', 'items.produk']);

        return view('admin.surat-jalan-print', ['invoice' => $invoice]);
    }

    /**
     * Halaman cetak invoice dan surat jalan sekaligus.
     */
    public function cetakKedua(Invoice $invoice): View
    {
        $invoice->load(['customer', 'ekspedisi', 'items.produk']);

        return view('admin.invoice-surat-jalan-print', ['invoice' => $invoice]);
    }

    /**
     * Hapus satu item dari invoice dan hitung ulang total harganya.
     */
    public function destroyItem(Invoice $invoice, ListInvoice $item): JsonResponse
    {
        if ($item->kode_invoice !== $invoice->kode_invoice) {
            abort(404);
        }

        DB::transaction(function () use ($invoice, $item): void {
            $item->delete();

            $subtotal = (int) $invoice->items()->sum('total_harga');
            $ppnPercent = (float) ($invoice->ppn ?? 0);
            $ppnAmount = (int) round($subtotal * $ppnPercent / 100);

            $invoice->update([
                'total_harga' => (string) ($subtotal + $ppnAmount),
            ]);
        });

        $invoice->load(['customer', 'ekspedisi', 'items']);

        return response()->json([
            'message' => 'Item berhasil dihapus.',
            'invoice' => $invoice,
        ]);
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
     * Susun daftar item invoice dari data yang sudah divalidasi.
     *
     * @param  array<string, mixed>  $validated
     * @return Collection<int, array<string, string>>
     */
    private function buildItems(array $validated): Collection
    {
        return collect($validated['items'])->map(function (array $item) use ($validated): array {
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
    }

    /**
     * Aturan validasi invoice.
     *
     * @return array<string, mixed>
     */
    private function rules(?int $ignoreInvoiceId = null): array
    {
        return [
            'kode_invoice' => [
                'required',
                'string',
                'max:50',
                Rule::unique('invoices', 'kode_invoice')->ignore($ignoreInvoiceId),
            ],
            'id_customer' => ['required', Rule::exists('customers', 'id')],
            'id_ekspedisi' => ['nullable', Rule::exists('ekspedisis', 'id')],
            'ppn' => ['nullable', 'numeric', 'min:0', 'max:100'],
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
