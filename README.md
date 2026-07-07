# Keuangan Sekolah – Sistem Manajemen Keuangan Sekolah

---

## 🎯 Deskripsi Singkat
Aplikasi **Keuangan Sekolah** adalah sistem berbasis web yang membantu sekolah dalam mengelola data siswa, pembayaran SPP, biaya tambahan, serta menampilkan laporan keuangan dalam bentuk dashboard interaktif. Dibangun dengan **Laravel 12** (PHP 8.3) dan **Bootstrap 5**, aplikasi ini menyediakan otentikasi standar serta login menggunakan Google.

---

## ✨ Fitur Utama

### ✅ Fitur Wajib (Sudah Implementasi)
- **Authentication**: Login, logout, register (email & password) + Google OAuth (Socialite).
- **Middleware Role**: `admin`, `petugas`, `siswa` dengan akses terbatas.
- **Database**:
  - 5 tabel master (`users`, `kelas`, `spp`, `biaya_lainnya`, `activity_logs`).
  - Relasi **One‑to‑Many** (kelas → siswa, spp → pembayaran, dll.).
  - Relasi **Many‑to‑Many** (pembayaran ↔ biaya_lainnya).
  - Migration, seeder, dan factory lengkap.
- **CRUD**: 5 modul utama (Kelas, SPP, Siswa, Pembayaran, Users) dengan validasi dan pagination.
- **Dashboard**: Ringkasan total data, pemasukan harian, tunggakan, statistik bulanan, grafik Chart.js.
- **Export**: Ekspor data ke **Excel** (Maatwebsite/Excel) dan **PDF** (DomPDF).
- **UI**: Tampilan responsif menggunakan **Bootstrap 5**.

### 🌟 Nilai Tambahan (Siap Dikembangkan)
- Login Google (sudah aktif).
- Activity Log (tabel `activity_logs`).
- (Opsional) Dark Mode, QR Code, Barcode Scanner, Email/WhatsApp Notification, Multiple Image Upload, Audit Trail, PWA.

---

## 🛠️ Instalasi & Setup
```bash
# 1. Clone repository
git clone https://github.com/username/keuangan_sekolah.git
cd keuangan_sekolah

# 2. Install dependencies
composer install
npm install   # optional, only if you compile assets

# 3. Salin file environment contoh & sesuaikan
cp .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Buat database & migrate + seed
php artisan migrate --seed

# 6. Jalankan server development
php artisan serve   # http://127.0.0.1:8000
```

### Konfigurasi Google OAuth
1. Buat **OAuth 2.0 Client ID** di Google Cloud Console.
2. Tambahkan **Authorized redirect URI**:
   ```
   https://keuangansekolah.my.id/auth/google/callback
   ```
3. Pada file `.env` isi variabel berikut:
   ```env
   GOOGLE_CLIENT_ID=your-client-id.apps.googleusercontent.com
   GOOGLE_CLIENT_SECRET=your-client-secret
   GOOGLE_REDIRECT=https://keuangansekolah.my.id/auth/google/callback
   APP_URL=https://keuangansekolah.my.id
   ```
4. Clear cache konfigurasi:
   ```bash
   php artisan config:clear && php artisan cache:clear
   ```

---

## 🚀 Cara Penggunaan
- **Admin / Petugas**: Masuk melalui `/login`, pilih peran pada saat registrasi atau ubah di database.
- **Siswa**: Dapat login dengan akun Google atau akun yang dibuat admin.
- **Dashboard**: Menampilkan statistik keuangan, grafik pembayaran bulanan, dan rekap per‑jenis.
- **Export**: Pada halaman laporan pilih **Export Excel** atau **Export PDF**.

---

## 🤝 Kontribusi
1. Fork repository ini.
2. Buat branch baru (`git checkout -b feature/awesome-feature`).
3. Lakukan perubahan & pastikan semua tes lolos (`php artisan test`).
4. Push ke fork Anda & buat Pull Request.

---

## 📄 Lisensi
Proyek ini dilisensikan di bawah **MIT License** – lihat berkas [LICENSE](LICENSE) untuk detail lebih lanjut.

---
