<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Layanan Pihak Ketiga
    |--------------------------------------------------------------------------
    |
    | File ini menyimpan kredensial untuk berbagai layanan pihak ketiga
    | yang digunakan oleh aplikasi POS Toko Material Ci Ali.
    |
    */

    'mailgun' => [
        'domain'   => env('MAILGUN_DOMAIN'),
        'secret'   => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme'   => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Telegram Bot
    |--------------------------------------------------------------------------
    |
    | Token bot dan chat_id Owner untuk pengiriman notifikasi harian
    | (laporan omset/profit dan alert stok kritis).
    |
    */

    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'chat_id'   => env('TELEGRAM_CHAT_ID'),
    ],

];
