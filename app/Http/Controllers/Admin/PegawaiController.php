<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Pegawai;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PegawaiController extends Controller
{
    /**
     * Daftar pegawai (JSON, mendukung pencarian nama, kode, dan jabatan).
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->trim()->value();

        $pegawais = Pegawai::query()
            ->with('jabatan')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('kode_pegawai', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhereHas('jabatan', fn ($query) => $query->where('jabatan', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json(['pegawais' => $pegawais]);
    }

    /**
     * Data awal form tambah pegawai.
     */
    public function create(): JsonResponse
    {
        return response()->json([
            'pegawai' => [
                'kode_pegawai' => $this->suggestKodePegawai(),
                'nama' => '',
                'id_jabatan' => '',
            ],
            'jabatans' => Jabatan::orderBy('jabatan')->get(),
        ]);
    }

    /**
     * Simpan pegawai baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());

        $pegawai = Pegawai::create($validated);
        $pegawai->load('jabatan');

        return response()->json([
            'message' => 'Pegawai berhasil ditambahkan.',
            'pegawai' => $pegawai,
        ], 201);
    }

    /**
     * Detail pegawai.
     */
    public function show(Pegawai $pegawai): JsonResponse
    {
        $pegawai->load('jabatan');

        return response()->json(['pegawai' => $pegawai]);
    }

    /**
     * Data awal form edit pegawai.
     */
    public function edit(Pegawai $pegawai): JsonResponse
    {
        return response()->json([
            'pegawai' => $pegawai,
            'jabatans' => Jabatan::orderBy('jabatan')->get(),
        ]);
    }

    /**
     * Perbarui pegawai.
     */
    public function update(Request $request, Pegawai $pegawai): JsonResponse
    {
        $validated = $request->validate($this->rules($pegawai));

        $pegawai->update($validated);
        $pegawai->load('jabatan');

        return response()->json([
            'message' => 'Pegawai berhasil diperbarui.',
            'pegawai' => $pegawai,
        ]);
    }

    /**
     * Hapus pegawai.
     */
    public function destroy(Pegawai $pegawai): JsonResponse
    {
        $pegawai->delete();

        return response()->json(['message' => 'Pegawai berhasil dihapus.']);
    }

    /**
     * Aturan validasi pegawai.
     *
     * @return array<string, mixed>
     */
    private function rules(?Pegawai $pegawai = null): array
    {
        return [
            'kode_pegawai' => [
                'required',
                'string',
                'max:30',
                Rule::unique('pegawais', 'kode_pegawai')->ignore($pegawai?->id),
            ],
            'nama' => ['required', 'string', 'max:50'],
            'id_jabatan' => ['required', Rule::exists('jabatans', 'id')],
        ];
    }

    /**
     * Buat saran kode pegawai berikutnya.
     */
    private function suggestKodePegawai(): string
    {
        $lastPegawai = Pegawai::query()
            ->where('kode_pegawai', 'like', 'PEG-%')
            ->orderByDesc('id')
            ->value('kode_pegawai');

        $nextNumber = $lastPegawai
            ? ((int) str_replace('PEG-', '', $lastPegawai)) + 1
            : ((int) Pegawai::max('id')) + 1;

        return 'PEG-'.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
