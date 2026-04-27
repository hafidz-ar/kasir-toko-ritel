<?php

namespace App\Http\Controllers;

use App\Services\TransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function __construct(private TransactionService $transactionService) {}

    /**
     * Buat transaksi baru.
     * Status otomatis 'pending' untuk employee, 'approved' untuk owner.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id'          => 'nullable|exists:customers,id',
            'discount_amount'      => 'nullable|numeric|min:0',
            'notes'                => 'nullable|string|max:1000',
            'items'                => 'required|array|min:1',
            'items.*.product_id'   => 'required|integer|exists:products,id',
            'items.*.quantity'     => 'required|numeric|min:0.0001',
            'items.*.selling_price' => 'required|numeric|min:0',
        ]);

        try {
            $transaction = $this->transactionService->createTransaction(
                $request->user(),
                $validated
            );

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dibuat.',
                'data'    => $transaction,
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi harga gagal.',
                'errors'  => $e->errors(),
            ], 422);
        }
    }

    /**
     * Ambil daftar transaksi pending hari ini (Owner only).
     */
    public function indexPending(): JsonResponse
    {
        $transactions = $this->transactionService->getPendingToday();

        return response()->json([
            'success' => true,
            'message' => 'Daftar transaksi pending hari ini berhasil diambil.',
            'data'    => $transactions,
        ], 200);
    }

    /**
     * Setujui semua transaksi pending hari ini (Owner only).
     */
    public function approveAll(): JsonResponse
    {
        $count = $this->transactionService->approveAllPendingToday();

        return response()->json([
            'success' => true,
            'message' => "{$count} transaksi berhasil disetujui.",
            'data'    => ['approved_count' => $count],
        ], 200);
    }
}
