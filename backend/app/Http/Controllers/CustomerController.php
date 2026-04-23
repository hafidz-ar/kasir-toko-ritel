<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\TransactionItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Tampilkan daftar semua pelanggan.
     */
    public function index(): JsonResponse
    {
        $customers = Customer::orderBy('name')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pelanggan berhasil diambil.',
            'data'    => $customers,
        ], 200);
    }

    /**
     * Tampilkan detail satu pelanggan.
     */
    public function show(int $id): JsonResponse
    {
        $customer = Customer::find($id);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail pelanggan berhasil diambil.',
            'data'    => $customer,
        ], 200);
    }

    /**
     * Tambah pelanggan baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'phone'      => 'nullable|string|max:20',
            'is_special' => 'nullable|boolean',
        ]);

        $customer = Customer::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pelanggan berhasil ditambahkan.',
            'data'    => $customer,
        ], 201);
    }

    /**
     * Update data pelanggan.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $customer = Customer::find($id);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        $validated = $request->validate([
            'name'       => 'sometimes|required|string|max:255',
            'phone'      => 'nullable|string|max:20',
            'is_special' => 'nullable|boolean',
        ]);

        $customer->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data pelanggan berhasil diperbarui.',
            'data'    => $customer->fresh(),
        ], 200);
    }

    /**
     * Hapus pelanggan.
     */
    public function destroy(int $id): JsonResponse
    {
        $customer = Customer::find($id);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        $customer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pelanggan berhasil dihapus.',
            'data'    => null,
        ], 200);
    }

    /**
     * Ambil histori harga terakhir pelanggan berdasarkan transaksi terbaru.
     * Mengembalikan harga dari transaction_items pada transaksi paling baru.
     */
    public function priceHistory(int $id): JsonResponse
    {
        $customer = Customer::find($id);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        // Ambil transaksi terbaru pelanggan berdasarkan transaction_date
        $latestTransaction = $customer->transactions()
            ->with('items.product')
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$latestTransaction) {
            return response()->json([
                'success' => true,
                'message' => 'Belum ada riwayat transaksi untuk pelanggan ini.',
                'data'    => [
                    'customer'            => $customer,
                    'latest_transaction'  => null,
                    'last_price'          => null,
                ],
            ], 200);
        }

        // Ambil harga jual dari item pertama transaksi terbaru sebagai "harga terakhir"
        $lastItem  = $latestTransaction->items->first();
        $lastPrice = $lastItem ? $lastItem->selling_price : null;

        return response()->json([
            'success' => true,
            'message' => 'Histori harga pelanggan berhasil diambil.',
            'data'    => [
                'customer'           => $customer,
                'latest_transaction' => $latestTransaction,
                'last_price'         => $lastPrice,
            ],
        ], 200);
    }
}
