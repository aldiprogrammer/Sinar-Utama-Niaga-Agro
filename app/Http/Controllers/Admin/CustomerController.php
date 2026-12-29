<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Daftar customer (JSON).
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->trim()->value();

        $customers = Customer::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('nama', 'like', "%{$search}%")
                        ->orWhere('nohp', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json(['customers' => $customers]);
    }

    /**
     * Data awal form tambah customer.
     */
    public function create(): JsonResponse
    {
        return response()->json([
            'customer' => ['nama' => '', 'alamat' => '', 'nohp' => ''],
        ]);
    }

    /**
     * Simpan customer baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());

        $customer = Customer::create($validated);

        return response()->json([
            'message' => 'Customer berhasil ditambahkan.',
            'customer' => $customer,
        ], 201);
    }

    /**
     * Detail customer.
     */
    public function show(Customer $customer): JsonResponse
    {
        return response()->json(['customer' => $customer]);
    }

    /**
     * Data awal form edit customer.
     */
    public function edit(Customer $customer): JsonResponse
    {
        return response()->json(['customer' => $customer]);
    }

    /**
     * Perbarui customer.
     */
    public function update(Request $request, Customer $customer): JsonResponse
    {
        $validated = $request->validate($this->rules());

        $customer->update($validated);

        return response()->json([
            'message' => 'Customer berhasil diperbarui.',
            'customer' => $customer,
        ]);
    }

    /**
     * Hapus customer.
     */
    public function destroy(Customer $customer): JsonResponse
    {
        $customer->delete();

        return response()->json(['message' => 'Customer berhasil dihapus.']);
    }

    /**
     * Aturan validasi customer.
     *
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:50'],
            'alamat' => ['required', 'string', 'max:50'],
            'nohp' => ['required', 'string', 'max:50'],
        ];
    }
}
