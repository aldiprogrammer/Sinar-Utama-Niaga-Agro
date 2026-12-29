<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    /**
     * Daftar produk (JSON, mendukung pencarian dan filter kategori).
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->trim()->value();
        $kategoriId = $request->string('kategori')->trim()->value();

        $produks = Produk::query()
            ->with('kategori')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('nama_produk', 'like', "%{$search}%")
                        ->orWhere('kode_produk', 'like', "%{$search}%");
                });
            })
            ->when($kategoriId !== '', fn ($query) => $query->where('id_kategori', $kategoriId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'produks' => $produks,
            'kategoris' => Kategori::orderBy('kategori')->get(),
        ]);
    }

    /**
     * Form data untuk membuat produk baru.
     */
    public function create(): JsonResponse
    {
        return response()->json([
            'produk' => [
                'kode_produk' => $this->suggestKodeProduk(),
                'tanggal_masuk' => now()->toDateString(),
                'nama_produk' => '',
                'satuan' => '',
                'id_kategori' => '',
                'stok' => 0,
                'harga_beli' => 0,
                'harga_jual' => 0,
            ],
            'kategoris' => Kategori::orderBy('kategori')->get(),
        ]);
    }

    /**
     * Simpan produk baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());

        $produk = Produk::create($validated);
        $produk->load('kategori');

        return response()->json([
            'message' => 'Produk berhasil ditambahkan.',
            'produk' => $produk,
        ], 201);
    }

    /**
     * Detail produk.
     */
    public function show(Produk $produk): JsonResponse
    {
        $produk->load('kategori');

        return response()->json(['produk' => $produk]);
    }

    /**
     * Form data untuk mengedit produk.
     */
    public function edit(Produk $produk): JsonResponse
    {
        $produk->load('kategori');

        return response()->json([
            'produk' => $produk,
            'kategoris' => Kategori::orderBy('kategori')->get(),
        ]);
    }

    /**
     * Perbarui produk.
     */
    public function update(Request $request, Produk $produk): JsonResponse
    {
        $validated = $request->validate($this->rules($produk));

        $produk->update($validated);
        $produk->load('kategori');

        return response()->json([
            'message' => 'Produk berhasil diperbarui.',
            'produk' => $produk,
        ]);
    }

    /**
     * Hapus produk.
     */
    public function destroy(Produk $produk): JsonResponse
    {
        $produk->delete();

        return response()->json(['message' => 'Produk berhasil dihapus.']);
    }

    /**
     * Aturan validasi produk.
     *
     * @return array<string, mixed>
     */
    private function rules(?Produk $produk = null): array
    {
        return [
            'kode_produk' => [
                'required',
                'string',
                'max:30',
                Rule::unique('produks', 'kode_produk')->ignore($produk?->id),
            ],
            'tanggal_masuk' => ['required', 'date'],
            'nama_produk' => ['required', 'string', 'max:50'],
            'satuan' => ['required', 'string', 'max:30'],
            'id_kategori' => ['required', Rule::exists('kategoris', 'id')],
            'stok' => ['required', 'integer', 'min:0'],
            'harga_beli' => ['required', 'integer', 'min:0'],
            'harga_jual' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * Buat saran kode produk berikutnya.
     */
    private function suggestKodeProduk(): string
    {
        $nextId = (int) Produk::max('id') + 1;

        return 'PRD-'.str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
    }
}
