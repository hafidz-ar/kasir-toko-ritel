<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi Pest PHP - POS Toko Material Ci Ali
|--------------------------------------------------------------------------
|
| File ini mendefinisikan konfigurasi global untuk Pest PHP testing.
| Setiap test menggunakan trait RefreshDatabase untuk memastikan
| database bersih sebelum setiap test dijalankan.
|
*/

uses(Tests\TestCase::class)->in('Feature');
uses(Tests\TestCase::class)->in('Unit');
