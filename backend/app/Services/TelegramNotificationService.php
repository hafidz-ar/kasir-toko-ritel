<?php

namespace App\Services;

use App\Models\NotificationLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramNotificationService
{
    private string $botToken;
    private string $chatId;

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token', '');
        $this->chatId   = config('services.telegram.chat_id', '');
    }

    /**
     * Kirim pesan ke Telegram Bot Owner.
     *
     * Jika pengiriman gagal (exception atau response tidak sukses),
     * kegagalan dicatat ke notification_logs dan method mengembalikan false
     * tanpa melempar ulang exception — agar Cron Job tetap berjalan.
     *
     * @param  string  $message  Teks pesan (mendukung HTML parse_mode)
     * @param  string  $type     Jenis notifikasi: 'daily_report' atau 'stock_alert'
     * @return bool
     */
    public function send(string $message, string $type = 'daily_report'): bool
    {
        try {
            $response = Http::post(
                "https://api.telegram.org/bot{$this->botToken}/sendMessage",
                [
                    'chat_id'    => $this->chatId,
                    'text'       => $message,
                    'parse_mode' => 'HTML',
                ]
            );

            if (! $response->successful()) {
                throw new \Exception('Telegram API error: ' . $response->body());
            }

            // Catat keberhasilan pengiriman
            NotificationLog::create([
                'type'      => $type,
                'recipient' => $this->chatId,
                'message'   => $message,
                'status'    => 'sent',
                'sent_at'   => now(),
            ]);

            return true;

        } catch (\Exception $e) {
            // Catat kegagalan — jangan lempar ulang exception
            Log::error('Pengiriman notifikasi Telegram gagal: ' . $e->getMessage());

            NotificationLog::create([
                'type'          => $type,
                'recipient'     => $this->chatId,
                'message'       => $message,
                'status'        => 'failed',
                'error_message' => $e->getMessage(),
                'sent_at'       => now(),
            ]);

            return false;
        }
    }
}
