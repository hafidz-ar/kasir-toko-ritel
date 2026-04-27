# POS Toko Material Ci Ali

Aplikasi kasir dan manajemen toko (Point of Sales) berbasis web untuk toko material/bangunan milik Ci Ali. Dibangun dengan **Laravel** (REST API) + **Vue.js 3 + Tailwind CSS** (SPA Frontend).

---

## Fitur Utama

- **Kasir (POS)** — transaksi penjualan dengan verifikasi visual barang via barcode scan
- **Manajemen Inventori** — stok, foto lokasi rak, dan `coordinate_tag` per barang
- **Kontrol Akses Berbasis Peran (RBAC)** — `owner` dan `employee` dengan hak akses berbeda
- **Approval Transaksi** — transaksi karyawan berstatus `pending`, perlu persetujuan Owner
- **Prediksi Stok & Laporan Harian** — notifikasi otomatis via Telegram Bot setiap malam
- **Input Suara** — pencarian barang menggunakan Web Speech API
- **Aksesibilitas Tinggi** — font besar, kontras tinggi, navigasi sederhana untuk pengguna lansia

---

## Struktur Proyek

```
kasir-toko-ritel/
├── backend/          # Laravel REST API
└── frontend/         # Vue.js 3 SPA
```

---

## Prasyarat

- PHP >= 8.2 + Composer
- Node.js >= 18 + npm
- MySQL
- (Opsional) Telegram Bot Token untuk notifikasi

---

## Setup Backend

```bash
cd backend
composer install
cp .env.example .env   # atau edit .env langsung
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Variabel `.env` yang wajib diisi:

```env
DB_CONNECTION=mysql
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=

TELEGRAM_BOT_TOKEN=token_bot_telegram
TELEGRAM_CHAT_ID=chat_id_owner
```

---

## Setup Frontend

```bash
cd frontend
npm install
npm run dev
```

Build produksi:

```bash
npm run build
```

---

## Akun Default (Seeder)

| Peran     | Email                  | Password |
|-----------|------------------------|----------|
| Owner     | owner@example.com      | password |
| Employee  | employee@example.com   | password |

---

## Penjadwalan & Queue

Untuk mengaktifkan notifikasi Telegram otomatis, tambahkan cron job di server:

```bash
* * * * * cd /path/to/backend && php artisan schedule:run >> /dev/null 2>&1
```

Jalankan queue worker secara terpisah:

```bash
php artisan queue:work
```

---

## Testing

**Backend (Pest PHP):**

```bash
cd backend
./vendor/bin/pest
./vendor/bin/pest --filter "NamaTest"   # test spesifik
```

**Frontend (Vitest):**

```bash
cd frontend
npx vitest run
npx vitest run --reporter=verbose
```

---

## API Endpoint Utama

| Method | Endpoint | Peran | Deskripsi |
|--------|----------|-------|-----------|
| POST | `/api/auth/login` | Public | Login |
| POST | `/api/auth/logout` | Auth | Logout |
| GET | `/api/products` | Auth | Daftar produk |
| GET | `/api/products/barcode/{code}` | Auth | Cari produk by barcode |
| POST | `/api/products` | Owner | Tambah produk |
| PUT | `/api/products/{id}/cost-price` | Owner | Ubah harga modal |
| GET | `/api/customers` | Auth | Daftar pelanggan |
| GET | `/api/customers/{id}/price-history` | Auth | Histori harga pelanggan |
| POST | `/api/transactions` | Auth | Buat transaksi |
| GET | `/api/transactions/pending` | Owner | Daftar transaksi pending |
| POST | `/api/transactions/approve-all` | Owner | Setujui semua pending |
| GET | `/api/analytics/stock-prediction` | Owner | Prediksi stok |
| GET | `/api/analytics/daily-report` | Owner | Laporan harian |

---

## Tech Stack

| Layer | Teknologi |
|-------|-----------|
| Backend | Laravel, Sanctum, Eloquent, MySQL |
| Frontend | Vue.js 3, Vite, Tailwind CSS, Pinia, Vue Router, Axios |
| Barcode | `@zxing/library` |
| Voice | Web Speech API |
| Notifikasi | Telegram Bot API |
| Testing | Pest PHP, Vitest, Vue Test Utils |
