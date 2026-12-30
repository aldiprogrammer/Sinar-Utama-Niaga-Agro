<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ekspedisi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EkspedisiController extends Controller
{
    /**
     * Daftar ekspedisi (JSON).
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->trim()->value();

        $ekspedisis = Ekspedisi::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('nama_ekspedisi', 'like', "%{$search}%")
                        ->orWhere('nohp', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json(['ekspedisis' => $ekspedisis]);
    }

    /**
     * Data awal form tambah ekspedisi.
     */
    public function create(): JsonResponse
    {
        return response()->json([
            'ekspedisi' => ['nama_ekspedisi' => '', 'alamat' => '', 'nohp' => ''],
        ]);
    }

    /**
     * Simpan ekspedisi baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());

        $ekspedisi = Ekspedisi::create($validated);

        return response()->json([
            'message' => 'Ekspedisi berhasil ditambahkan.',
            'ekspedisi' => $ekspedisi,
        ], 201);
    }

    /**
     * Detail ekspedisi.
     */
    public function show(Ekspedisi $ekspedisi): JsonResponse
    {
        return response()->json(['ekspedisi' => $ekspedisi]);
    }

    /**
     * Data awal form edit ekspedisi.
     */
    public function edit(Ekspedisi $ekspedisi): JsonResponse
    {
        return response()->json(['ekspedisi' => $ekspedisi]);
    }

    /**
     * Perbarui ekspedisi.
     */
    public function update(Request $request, Ekspedisi $ekspedisi): JsonResponse
    {
        $validated = $request->validate($this->rules());

        $ekspedisi->update($validated);

        return response()->json([
            'message' => 'Ekspedisi berhasil diperbarui.',
            'ekspedisi' => $ekspedisi,
        ]);
    }

    /**
     * Hapus ekspedisi.
     */
    public function destroy(Ekspedisi $ekspedisi): JsonResponse
    {
        $ekspedisi->delete();

        return response()->json(['message' => 'Ekspedisi berhasil dihapus.']);
    }

    /**
     * Aturan validasi ekspedisi.
     *
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'nama_ekspedisi' => ['required', 'string', 'max:50'],
            'alamat' => ['required', 'string', 'max:200'],
            'nohp' => ['required', 'string', 'max:50'],
        ];
    }
}
