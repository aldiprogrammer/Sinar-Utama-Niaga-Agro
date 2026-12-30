<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Pegawai;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JabatanController extends Controller
{
    /**
     * Daftar jabatan (JSON, mendukung pencarian nama jabatan).
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->trim()->value();

        $jabatans = Jabatan::query()
            ->withCount('pegawais')
            ->when($search !== '', fn ($query) => $query->where('jabatan', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json(['jabatans' => $jabatans]);
    }

    /**
     * Data awal form tambah jabatan.
     */
    public function create(): JsonResponse
    {
        return response()->json([
            'jabatan' => ['jabatan' => ''],
        ]);
    }

    /**
     * Simpan jabatan baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());

        $jabatan = Jabatan::create($validated);

        return response()->json([
            'message' => 'Jabatan berhasil ditambahkan.',
            'jabatan' => $jabatan,
        ], 201);
    }

    /**
     * Detail jabatan.
     */
    public function show(Jabatan $jabatan): JsonResponse
    {
        return response()->json(['jabatan' => $jabatan]);
    }

    /**
     * Data awal form edit jabatan.
     */
    public function edit(Jabatan $jabatan): JsonResponse
    {
        return response()->json(['jabatan' => $jabatan]);
    }

    /**
     * Perbarui jabatan.
     */
    public function update(Request $request, Jabatan $jabatan): JsonResponse
    {
        $validated = $request->validate($this->rules($jabatan));

        $jabatan->update($validated);

        return response()->json([
            'message' => 'Jabatan berhasil diperbarui.',
            'jabatan' => $jabatan,
        ]);
    }

    /**
     * Hapus jabatan.
     */
    public function destroy(Jabatan $jabatan): JsonResponse
    {
        if (Pegawai::where('id_jabatan', (string) $jabatan->id)->exists()) {
            return response()->json([
                'message' => 'Jabatan tidak dapat dihapus karena masih digunakan oleh pegawai.',
            ], 422);
        }

        $jabatan->delete();

        return response()->json(['message' => 'Jabatan berhasil dihapus.']);
    }

    /**
     * Aturan validasi jabatan.
     *
     * @return array<string, mixed>
     */
    private function rules(?Jabatan $jabatan = null): array
    {
        return [
            'jabatan' => [
                'required',
                'string',
                'max:50',
                Rule::unique('jabatans', 'jabatan')->ignore($jabatan?->id),
            ],
        ];
    }
}
