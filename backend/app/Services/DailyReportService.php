<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;

class DailyReportService
{
    /**
     * Hitung laporan harian: omset, profit, dan jumlah transaksi.
     *
     * @param  string  $date  Format: YYYY-MM-DD
     * @return array{date: string, total_omset: float, total_profit: float, total_transactions: int}
     */
    public function getDailyReport(string $date): array
    {
        // Omset = total final_amount dari transaksi approved pada tanggal tersebut
        $totalOmset = Transaction::where('status', 'approved')
            ->whereDate('transaction_date', $date)
            ->sum('final_amount');

        // Profit = sum((selling_price - min_price) * quantity) dari item transaksi approved
        $totalProfit = TransactionItem::join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transactions.status', 'approved')
            ->whereDate('transactions.transaction_date', $date)
            ->sum(DB::raw('(transaction_items.selling_price - transaction_items.min_price) * transaction_items.quantity'));

        // Jumlah transaksi approved pada tanggal tersebut
        $totalTransaksi = Transaction::where('status', 'approved')
            ->whereDate('transaction_date', $date)
            ->count();

        return [
            'date'               => $date,
            'total_omset'        => (float) $totalOmset,
            'total_profit'       => (float) $totalProfit,
            'total_transactions' => (int) $totalTransaksi,
        ];
    }
}
