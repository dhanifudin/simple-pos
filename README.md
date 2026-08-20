# Simple POS — Aplikasi Studi Kasus Pemrograman Web Lanjut (SIB)

Aplikasi Point of Sale (POS)/kasir UMKM sederhana berbasis Laravel 12. Ini adalah
**demonstrasi dosen** untuk mata kuliah *Pemrograman Web Lanjut* (RTI254007, Prodi D4 Sistem
Informasi Bisnis) — dibangun bertahap mengikuti RPS di
`../RTI254007-pemrograman-web-lanjut-sib/`, dan menjadi rujukan arsitektur bagi proyek PBL
mahasiswa.

## Menjalankan proyek

Environment PHP disediakan lewat Nix (lihat `shell.nix`, dibuat dengan `php-init`).

```bash
# masuk shell (php + composer tersedia)
nix-shell shell.nix

# atau via direnv (sekali izinkan)
direnv allow

composer install
cp .env.example .env      # jika belum ada .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Tidak ada langkah build frontend — tampilan pakai Tailwind CSS via CDN, cukup `php artisan serve`.

## Akun demo (dari seeder)

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@pos.test` | `password` |
| Kasir | `kasir@pos.test` | `password` |

## Menjalankan test

```bash
nix-shell shell.nix --run "php artisan test"
```

13 test (27 assertion): login/logout, otorisasi berbasis peran (kasir diblokir dari halaman
admin), transaksi POS (dekremen stok & perhitungan total), alur token API (login → transaksi).

## Increment ↔ minggu RPS

Setiap commit git dilabeli `increment N` dan berkorespondensi dengan minggu RPS di
`RTI254007 Pemrograman Web Lanjut SIB - RPS.tex`. Ini adalah artefak yang didemonstrasikan
dosen tiap minggu di kelas.

| Increment | Minggu RPS | Topik | Yang dibangun |
|---|---|---|---|
| 1 | 1 | Arsitektur web, framework, environment | Setup proyek Laravel, repo Git, SQLite |
| 2 | 2 | HTTP, MVC, routing, controller | Route & controller produk/transaksi |
| 3 | 3 | Templating, komponen, asset bundling | Layout Blade + Tailwind CDN, halaman POS |
| 4–5 | 4–5 | Desain DB, migrasi, ORM, relasi | Skema (produk, kategori, transaksi), model Eloquent |
| 6 | 6 | Validasi & sanitasi | FormRequest produk & transaksi |
| 7 | 7 | Autentikasi, RBAC | Login, middleware `role:admin` |
| — | 8 (UTS) | Milestone studi kasus | Demo aplikasi hasil increment 1–7 |
| 9 | 9 | Pengolahan data, import/export | Laporan penjualan (CSV export), import produk (CSV) |
| 10 | 10 | Arsitektur & desain API | Sanctum token auth, API produk/transaksi untuk kasir mobile |

Minggu 11–15 (PBL): tim mahasiswa membangun aplikasi pada domain bisnis pilihan sendiri,
menjadikan struktur proyek ini (skema → model → controller/route → view → validasi → auth →
laporan → API) sebagai referensi arsitektur.

## Struktur fitur

- **Kasir (POS)** — `/pos`: pilih produk dari grid, keranjang dinamis (JS), simpan transaksi
  (stok didekremen dalam DB transaction dengan row lock).
- **Admin** — `/products`, `/categories`: CRUD produk & kategori (middleware `role:admin`).
- **Laporan** — `/reports`: filter tanggal, total penjualan, export CSV; `/reports/import`:
  import produk dari CSV.
- **API kasir mobile** — `POST /api/login` (token Sanctum), `GET /api/products`,
  `POST /api/transactions` (header `Authorization: Bearer <token>`).

## Model data

```
categories 1──* products 1──* transaction_details *──1 transactions *──1 users
```

- `users.role`: `admin` | `kasir`
- `transactions.total`, `transaction_details.subtotal`: dihitung server-side, bukan dari input klien.
