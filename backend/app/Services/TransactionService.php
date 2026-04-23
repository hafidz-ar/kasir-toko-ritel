<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionService
{
    /**
     * Buat transaksi baru beserta item-itemnya.
     *
     * Validasi:
     * - selling_price >= min_price untuk setiap item (HTTP 422 jika dilanggar)
     * - Status otomatis 'pending' untuk user dengan role 'employee'
     * - Snapshot min_price disimpan ke transaction_items
     *
     * @param  User   $user     Pengguna yang membuat transaksi
     * @param  array  $data     Data transaksi (customer_id, items, discount_amount, notes)
     * @return Transaction
     * @throws ValidationException
     */
    public function createTransaction(User $user, array $data): Transaction
    {
        // Validasi harga setiap item sebelum menyimpan apapun
        $this->validateItemPrices($data['items']);

        return DB::transaction(function () use ($user, $data) {
            $items = $data['items'];

            // Hitung total_amount dari subtotal setiap item
            $totalAmount = 0;
            $itemsToCreate = [];

            foreach ($items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $subtotal = $item['selling_price'] * $item['quantity'];
                $totalAmount += $subtotal;

                $itemsToCreate[] = [
                    'product_id'    => $item['product_id'],
                    'quantity'      => $item['quantity'],
                    'selling_price' => $item['selling_price'],
                    'min_price'     => $product->min_price, // snapshot saat transaksi
                    'subtotal'      => $subtotal,
                ];
            }

            $discountAmount = $data['discount_amount'] ?? 0;
            $finalAmount    = max(0, $totalAmount - $discountAmount);

            // Status: employee → pending, owner → approved
            $status = $user->role === 'employee' ? 'pending' : 'approved';

            $transaction = Transaction::create([
                'customer_id'     => $data['customer_id'] ?? null,
                'user_id'         => $user->id,
                'status'          => $status,
                'total_amount'    => $totalAmount,
                'discount_amount' => $discountAmount,
                'final_amount'    => $finalAmount,
                'notes'           => $data['notes'] ?? null,
                'transaction_date' => now()->toDateString(),
            ]);

            $transaction->items()->createMany($itemsToCreate);

            return $transaction->load('items.product', 'customer', 'user');
        });
    }

    /**
     * Ambil semua transaksi pending hari ini.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getPendingToday()
    {
        return Transaction::with(['items.product', 'customer', 'user'])
            ->where('status', 'pending')
            ->whereDate('transaction_date', now()->toDateString())
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Setujui semua transaksi pending hari ini dalam satu query.
     *
     * @return int Jumlah transaksi yang disetujui
     */
    public function approveAllPendingToday(): int
    {
        return Transaction::where('status', 'pending')
            ->whereDate('transaction_date', now()->toDateString())
            ->update(['status' => 'approved']);
    }

    /**
     * Validasi bahwa selling_price >= min_price untuk setiap item.
     *
     * @param  array  $items
     * @throws ValidationException
     */
    private function validateItemPrices(array $items): void
    {
        $errors = [];

        foreach ($items as $index => $item) {
            $product = Product::find($item['product_id']);

            if (!$product) {
                $errors["items.{$index}.product_id"] = ["Produk dengan ID {$item['product_id']} tidak ditemukan."];
                continue;
            }

            if ($item['selling_price'] < $product->min_price) {
                $errors["items.{$index}.selling_price"] = [
                    "Harga jual untuk produk '{$product->name}' (Rp " . number_format($item['selling_price'], 0, ',', '.') . ") "
                    . "tidak boleh lebih rendah dari harga minimum (Rp " . number_format($product->min_price, 0, ',', '.') . ")."
                ];
            }
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }
    }
}
