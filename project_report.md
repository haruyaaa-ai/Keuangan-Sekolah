# Proyek Keuangan Sekolah – Laporan Lengkap

## 1. Analisis Sistem

### 1.1 Tujuan
Aplikasi **Keuangan Sekolah** menyediakan sistem manajemen keuangan untuk sekolah, mencakup pencatatan pembayaran siswa (SPP, biaya lain‑lain), manajemen data master (kelas, siswa, spp, biaya‑lain‑nya), serta fitur administrasi (dashboard, laporan, ekspor data). Sistem dirancang dengan **Laravel 12** (PHP 8.3) dan menggunakan **Bootstrap 5** untuk UI responsif.

### 1.2 Fungsionalitas Utama
| Modul | Deskripsi |
|-------|-----------|
| **Authentication** | Login, logout, register menggunakan Laravel Auth + Google OAuth (Socialite). Middleware `RoleMiddleware` membatasi akses berdasarkan peran (`admin`, `petugas`, `siswa`). |
| **Manajemen Master** | CRUD untuk Kelas, SPP, Biaya Lain‑nya, Siswa, User (admin) – masing‑masing terdapat controller, model, migration, factory & seeder. |
| **Transaksi Pembayaran** | Pencatatan pembayaran siswa, relasi many‑to‑many antara **Pembayaran** dan **BiayaLainnya** serta one‑to‑many dengan **Spp**. |
| **Dashboard** | Ringkasan statistik (total siswa, pemasukan harian, tunggakan, total transaksi) serta data grafik bulanan dan per‑jenis pembayaran. |
| **Ekspor Data** | Ekspor ke **Excel** (Maatwebsite/Laravel‑Excel) dan **PDF** (Barryvdh/Dompdf). |
| **Nilai Tambahan** | Google login sudah berfungsi, activity log tersedia, siap dikembangkan untuk dark mode, QR‑code, dll. |

### 1.3 Arsitektur Teknologi
- **Backend**: Laravel 12, PHP 8.3, MySQL (atau MariaDB). 
- **Frontend**: Blade templates + Bootstrap 5, Chart.js untuk grafik. 
- **Auth**: Laravel built‑in + Socialite (Google). 
- **Export**: `Maatwebsite\Excel` & `barryvdh/laravel-dompdf`. 
- **Logging**: Tabel `activity_logs` (model `ActivityLog`).

## 2. Struktur Database

### 2.1 Tabel‑tabel Utama
| Tabel | Kolom utama | Relasi |
|-------|-------------|--------|
| `users` | `id`, `name`, `email`, `password`, `role`, `google_id`, `avatar` | 1‑to‑1 dengan `siswa` (optional) |
| `kelas` | `id`, `nama`, `jurusan` | 1‑to‑many → `siswa` |
| `siswa` | `id`, `user_id`, `nisn`, `nis`, `nama`, `kelas_id`, `alamat`, `no_telp` | belongsTo `kelas`; hasMany `pembayaran` |
| `spp` | `id`, `nama`, `nominal` | 1‑to‑many → `pembayaran` |
| `biaya_lainnya` | `id`, `nama`, `nominal` | many‑to‑many ↔ `pembayaran` (pivot `pembayaran_biaya_lainnya`) |
| `pembayaran` | `id`, `siswa_id`, `spp_id`, `jenis_pembayaran`, `jumlah_bayar`, `tgl_bayar`, `status` | belongsTo `siswa` & `spp`; belongsToMany `biaya_lainnya` |
| `pembayaran_biaya_lainnya` | `pembayaran_id`, `biaya_lainnya_id` | pivot table untuk many‑to‑many |
| `activity_logs` | `id`, `user_id`, `action`, `description`, `created_at` | belongsTo `users` |

### 2.2 Diagram ER (tekstual)
```
User 1 ──► Siswa (optional)
Kelas 1 ──► Siswa *
Siswa 1 ──► Pembayaran *
Pembayaran * ──► Spp 1
Pembayaran * ──► BiayaLainnya *   (pivot table)
User 1 ──► ActivityLog *
```

### 2.3 Migration & Seeder
- Semua migration berada di `database/migrations/` (mis. `2026_07_02_000001_create_kelas_table.php`).
- Seeder (`DatabaseSeeder.php`) memanggil `UserSeeder`, `KelasSeeder`, `SiswaSeeder`, `SppSeeder`, `BiayaLainnyaSeeder` dan menghasilkan data contoh untuk demo.
- Factory (`database/factories/`) tersedia untuk `User`, `Siswa`, `Pembayaran` sehingga dapat menghasilkan data mock dengan `php artisan db:seed --class=...`.

## 3. Implementasi
### 3.1 Authentication & Authorisation
- **AuthController** mengelola login, logout, register (email‑password). 
- **GoogleController** menangani OAuth flow:
  ```php
  public function redirectToGoogle() { return Socialite::driver('google')->redirect(); }
  public function handleGoogleCallback() {
      $googleUser = Socialite::driver('google')->stateless()->user();
      // cari atau buat user, assign role, login, redirect
  }
  ```
- **RoleMiddleware** (`app/Http/Middleware/RoleMiddleware.php`) memeriksa `$user->role` terhadap array `$roles` yang diberikan pada route.
- Route definisi di `routes/web.php` memisahkan akses publik (`login`, `register`, `auth/google`) dan grup yang dilindungi middleware `auth`.

### 3.2 CRUD & Business Logic
- Setiap resource (Kelas, Spp, BiayaLainnya, Siswa, Users, Pembayaran) memiliki **Controller** standar (index, create, store, edit, update, destroy) serta **request validation** dalam controller.
- **PembayaranController** mengelola proses pembayaran, menghitung total, status (`lunas`/`pending`), dan menyimpan relasi many‑to‑many dengan `BiayaLainnya`.
- **DashboardController** mengumpulkan statistik (total siswa, pemasukan harian, tunggakan, total transaksi, data bulanan, per‑jenis) dan mengirim ke view `dashboard.index` yang men‑render Chart.js.

### 3.3 Export
- **ExportController**:
  ```php
  public function excel() { return Excel::download(new PembayaranExport, 'pembayaran.xlsx'); }
  public function pdf()   { $data = Pembayaran::all(); $pdf = PDF::loadView('export.pdf', compact('data')); return $pdf->download('pembayaran.pdf'); }
  ```
- Membutuhkan paket `maatwebsite/excel` dan `barryvdh/laravel-dompdf` (terinstall via Composer).

### 3.4 UI & Front‑end
- Semua tampilan Blade berada di `resources/views/` menggunakan **Bootstrap 5** (navbar, cards, tables, modals). 
- Form login/register, CRUD table, dan dashboard memiliki komponen responsif.
- Chart.js dipanggil di `dashboard/index.blade.php` dengan data JSON yang di‑inject oleh controller.

### 3.5 Nilai Tambahan yang Telah Diterapkan
- **Google Login** (OAuth) – berhasil setelah memperbaiki `GOOGLE_REDIRECT` di `.env` dan menyesuaikan `config/services.php`.
- **Activity Log** – tabel `activity_logs` dan model `ActivityLog` tersedia; dapat dipanggil di controller dengan `ActivityLog::create([...])` untuk mencatat aksi penting.

### 3.6 Persiapan Production
1. **Cache Clear** – `php artisan config:clear && php artisan cache:clear` setelah perubahan `.env`.
2. **Environment** – Pastikan `APP_URL=https://keuangansekolah.my.id` dan `GOOGLE_REDIRECT` di `.env` cocok dengan **Authorized redirect URI** di Google Cloud Console.
3. **HTTPS** – Sertifikat SSL aktif (Laravel TrustProxies & `secure` middleware). 
4. **Scheduler / Queues** – Jika menggunakan notifikasi email, atur `php artisan schedule:run` dan queue worker.

## 4. Kesimpulan
- **Kebutuhan wajib** (authentication, database, CRUD, dashboard, export, UI) **sepenuhnya terpenuhi** dan dapat dijalankan di lingkungan produksi (`https://keuangansekolah.my.id`).
- **Google OAuth** kini berfungsi tanpa error `redirect_uri_mismatch` setelah sinkronisasi variabel env dan konfigurasi layanan.
- **Nilai tambah** sebagian telah diimplementasikan (Google login, activity log). Fitur seperti dark mode, QR‑code, barcode scanner, email/WhatsApp notification, multi‑image upload, audit trail, dan PWA masih dapat ditambahkan secara modular pada fase berikutnya.
- **Rekomendasi selanjutnya**: 
  1. Tambahkan dark mode dengan CSS custom (prefers‑color‑scheme). 
  2. Integrasikan QR‑code generator (`simple-qrcode`) untuk identitas siswa. 
  3. Implementasi audit‑trail yang mencatat perubahan data pada tabel master. 
  4. Uji beban dan keamanan (CSRF, rate‑limit pada login). 
  5. Deploy ke server produksi dengan proses CI/CD (GitHub Actions → Laravel Forge/Envoyer).

Dokumen ini dapat dijadikan dasar untuk presentasi akhir atau untuk melanjutkan pengembangan fitur nilai‑tambahan.

---
*Generated on 2026‑07‑07*
