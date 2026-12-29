<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    /**
     * Daftar kategori (JSON).
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->trim()->value();

        $kategoris = Kategori::query()
            ->withCount('produks')
            ->when($search !== '', fn ($query) => $query->where('kategori', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json(['kategoris' => $kategoris]);
    }

    /**
     * Data awal form tambah kategori.
     */
    public function create(): JsonResponse
    {
        return response()->json(['kategori' => ['kategori' => '']]);
    }

    /**
     * Simpan kategori baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());

        $kategori = Kategori::create($validated);

        return response()->json([
            'message' => 'Kategori berhasil ditambahkan.',
            'kategori' => $kategori,
        ], 201);
    }

    /**
     * Detail kategori.
     */
    public function show(Kategori $kategori): JsonResponse
    {
        return response()->json(['kategori' => $kategori]);
    }

    /**
     * Data awal form edit kategori.
     */
    public function edit(Kategori $kategori): JsonResponse
    {
        return response()->json(['kategori' => $kategori]);
    }

    /**
     * Perbarui kategori.
     */
    public function update(Request $request, Kategori $kategori): JsonResponse
    {
        $validated = $request->validate($this->rules($kategori));

        $kategori->update($validated);

        return response()->json([
            'message' => 'Kategori berhasil diperbarui.',
            'kategori' => $kategori,
        ]);
    }

    /**
     * Hapus kategori.
     */
    public function destroy(Kategori $kategori): JsonResponse
    {
        if ($kategori->produks()->exists()) {
            return response()->json([
                'message' => 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.',
            ], 422);
        }

        $kategori->delete();

        return response()->json(['message' => 'Kategori berhasil dihapus.']);
    }

    /**
     * Aturan validasi kategori.
     *
     * @return array<string, mixed>
     */
    private function rules(?Kategori $kategori = null): array
    {
        return [
            'kategori' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kategoris', 'kategori')->ignore($kategori?->id),
            ],
        ];
    }
}
