<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Pilihan role pengguna.
     *
     * @var array<string, string>
     */
    private const ROLES = [
        'admin' => 'Admin',
        'super_admin' => 'Super Admin',
    ];

    /**
     * Pilihan hak akses (menu) yang bisa dicentang.
     *
     * @var array<string, string>
     */
    private const PERMISSIONS = [
        'dashboard' => 'Dashboard',
        'produks' => 'Produk',
        'kategoris' => 'Kategori Produk',
        'ekspedisis' => 'Ekspedisi',
        'jabatans' => 'Jabatan',
        'pegawais' => 'Pegawai',
        'customers' => 'Customer',
        'invoices' => 'Order',
        'penggunas' => 'Pengguna',
    ];

    /**
     * Daftar pengguna (JSON, mendukung pencarian username dan role).
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->trim()->value();

        $users = User::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('username', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'users' => $users,
            'roles' => self::ROLES,
            'permissions' => self::PERMISSIONS,
        ]);
    }

    /**
     * Data awal form tambah pengguna.
     */
    public function create(): JsonResponse
    {
        return response()->json([
            'user' => [
                'username' => '',
                'role' => 'admin',
                'permissions' => [],
            ],
            'roles' => self::ROLES,
            'permissions' => self::PERMISSIONS,
        ]);
    }

    /**
     * Simpan pengguna baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());

        $user = User::create([
            'username' => $validated['username'],
            'role' => $validated['role'],
            'permissions' => $this->normalizePermissions($validated['permissions'] ?? []),
            'password' => $validated['password'],
        ]);

        return response()->json([
            'message' => 'Pengguna berhasil ditambahkan.',
            'user' => $user,
        ], 201);
    }

    /**
     * Detail pengguna.
     */
    public function show(User $user): JsonResponse
    {
        return response()->json(['user' => $user]);
    }

    /**
     * Data awal form edit pengguna.
     */
    public function edit(User $user): JsonResponse
    {
        return response()->json([
            'user' => $user,
            'roles' => self::ROLES,
            'permissions' => self::PERMISSIONS,
        ]);
    }

    /**
     * Perbarui pengguna.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate($this->rules($user->id));

        $data = [
            'username' => $validated['username'],
            'role' => $validated['role'],
            'permissions' => $this->normalizePermissions($validated['permissions'] ?? []),
        ];

        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);

        return response()->json([
            'message' => 'Pengguna berhasil diperbarui.',
            'user' => $user,
        ]);
    }

    /**
     * Hapus pengguna.
     */
    public function destroy(User $user): JsonResponse
    {
        $user->delete();

        return response()->json(['message' => 'Pengguna berhasil dihapus.']);
    }

    /**
     * Aturan validasi pengguna.
     *
     * @return array<string, mixed>
     */
    private function rules(?int $ignoreUserId = null): array
    {
        return [
            'username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('users', 'username')->ignore($ignoreUserId),
            ],
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(array_keys(self::PERMISSIONS))],
            'password' => [$ignoreUserId ? 'nullable' : 'required', 'string', 'min:6'],
        ];
    }

    /**
     * Pastikan hanya hak akses yang tersedia yang disimpan.
     *
     * @param  array<int, string>  $permissions
     * @return array<int, string>
     */
    private function normalizePermissions(array $permissions): array
    {
        return array_values(array_intersect(array_keys(self::PERMISSIONS), $permissions));
    }
}
