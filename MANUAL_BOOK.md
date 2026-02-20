# AutoScheduler — Manual Book

Versi: 1.0 (2025-11-29)

Manual ini dibuat untuk membantu pengguna dan pengembang memahami, menginstal, menjalankan, dan mengoperasikan sistem AutoScheduler — aplikasi penjadwalan kuliah berbasis Laravel yang menggabungkan generator otomatis dan hybrid interactive scheduling.

---

## Daftar Isi
- 1. Ringkasan & Tujuan
- 2. Persyaratan Sistem
- 3. Instalasi & Setup
- 4. Arsitektur & Komponen Utama
- 5. Fitur Utama (User) — Panduan Penggunaan
  - 5.1 Dashboard
  - 5.2 Master Data (Dosen, Kelas, Ruangan, Mata Kuliah)
  - 5.3 Generate Jadwal (Graph Coloring)
  - 5.4 Hybrid Scheduling (Availability Matrix + One-Click Allocation)
  - 5.5 Lihat Jadwal / Reset / Undo
  - 5.6 Penjadwalan Manual
- 6. Administrator / Developer Guide
  - 6.1 Struktur Database penting
  - 6.2 Services & Controllers Kritis
  - 6.3 Menulis dan Menjalankan Tests
- 7. UI, Ornament & Interaksi (pengguna akhir)
- 8. Troubleshooting & FAQ
- 9. Contact / Support / Lisensi

---

## 1. Ringkasan & Tujuan
AutoScheduler adalah sistem penjadwalan kuliah yang menggabungkan: sebuah generator otomatis (Graph Coloring) untuk menghasilkan jadwal tanpa konflik; dan sistem Hybrid Scheduling yang interaktif, memungkinkan user memilih slot kosong dan otomatis mengalokasikan dosen/ruangan/kelas.

Tujuan manual ini:
- Panduan instalasi dan konfigurasi cepat
- Panduan penggunaan fitur utama untuk pengguna akhir (admin/kurikulum)
- Panduan developer untuk memahami arsitektur, menambah fitur, dan menulis tests

---

## 2. Persyaratan Sistem
- OS: Linux / macOS / Windows (dev environment)
- PHP >= 8.1 (sesuaikan .env)
- Composer (dependency management)
- MySQL / MariaDB / SQLite (untuk test) sebagai DB
- Node.js + npm (opsional untuk assets/JS jika diperlukan)

Disarankan menyiapkan environment lokal: PHP + Composer + Node (opsional) dan run:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed    # optional
php artisan serve
```

---

## 3. Instalasi & Setup (langkah demi langkah)
1. Clone repository
2. Install composer dependencies
   - composer install
3. Salin file konfigurasi environment
   - cp .env.example .env
4. Edit `.env` untuk menyesuaikan DB (DB_DATABASE, DB_USERNAME, DB_PASSWORD)
5. Generate application key
   - php artisan key:generate
6. Buat database & jalankan migration
   - php artisan migrate
7. Opsional: seed data contoh
   - php artisan db:seed
8. Jalankan server development
   - php artisan serve

Catatan developer: ada fitur `WEAK_LOGIN` yang membantu testing/dev environment; lihat README untuk pengaturan `WEAK_LOGIN=true` pada local/testing.

---

## 4. Arsitektur & Komponen Utama
AutoScheduler dibangun memakai Laravel + Blade views. Komponen penting:

- Controllers
  - `PenjadwalanController` — Generate, save runs, apply runs, reset/rollback behavior
  - `HybridSchedulingController` — API untuk Availability Matrix, slot details, allocation preview/confirm
  - `JadwalController` — Lihat jadwal, reset-all, undo (soft-delete)

- Services
  - `SchedulerService` — Graph Coloring generator
  - `AvailabilityService` — produce availability matrix, list of available resources for a slot
  - `ResourceAllocatorService` — allocation logic for a single slot

- Models
  - `Jadwal` (schedule), `Kelas`, `Dosen`, `Ruangan`, `MataKuliah`, `ScheduleRun`, `ScheduleRunItem`

- Views & Client
  - Blade templates under `resources/views/` — pages include `penjadwalan/generate`, `hybrid-scheduling/index`, `jadwal/index`, etc.

Flow ringkas: user dapat gunakan Generate (Graph Coloring) untuk membuat jadwal secara batch, atau gunakan Hybrid Scheduling untuk memilih slot tertentu dan meminta sistem mengalokasikan resources secara otomatis.

---

## 5. Fitur Utama (User) — Panduan Penggunaan

### 5.1 Dashboard
- Menampilkan ringkasan statistik: jumlah dosen, ruangan, jadwal yang dihasilkan, utilization.

### 5.2 Master Data
- Kelola `Dosen`, `Kelas`, `Ruangan`, `Mata Kuliah` lewat menu Master Data (CRUD)
- Pastikan tiap data milik `user_id` saat multi-user environment — model scope `currentUser()` memastikan isolasi data.

### 5.3 Generate Jadwal (Graph Coloring)
Lokasi: `Generate Jadwal` → Form

Langkah:
1. Pilih `prodi` (opsional)
2. Klik `Preview` untuk menjalankan dry-run (lihat berapa kelas berhasil/skip)
3. Klik `Apply (Commit)` untuk menyimpan jadwal yang dihasilkan

Opsi `Replace existing generated schedules` akan mengganti hasil generate user sebelumnya (safe — controller akan soft-delete/force-delete sebelumnya saat apply sesuai setting).

Catatan debugging: controller sekarang menjalankan scheduler sebagai dry-run dan controllerlah yang menyimpan hasil ke DB, memastikan meta (`generated_by` dan `generated_run_id`) untuk traceability.

### 5.4 Hybrid Scheduling (Availability Matrix + One-Click Allocation)
Lokasi: `Hybrid Schedule` → Matrix View (Hari × Slot waktu)

Fitur yang tersedia:
- Availability Matrix: warna hijau/kuning/merah menentukan kelayakan slot
- Klik slot (hanya yang green/yellow) → tampilkan panel preview
- Preview akan memilih resources otomatis (Dosen, Ruangan, Mata Kuliah) berdasarkan available resources dan rules
- Confirm → menyimpan jadwal

Contoh langkah singkat:
1. Navigasi ke `/hybrid-scheduling`
2. Pilih Prodi (opsional) dan pilih slot berwarna hijau atau kuning
3. Pilih Kelas di panel preview jika diperlukan
4. Tekan Confirm → jadwal akan tersimpan ke tabel `jadwal`

### 5.5 Lihat Jadwal / Reset / Undo
- Halaman `Lihat Jadwal` menampilkan jadwal per-user, dengan opsi untuk reset hasil generate (soft-delete) dan reset-all (hapus semua jadwal user) serta undo restore.
- Reset run (generate) memungkinkan menghapus entri jadwal yang dibuat dari satu run tertentu dan mendukung undo jika soft-deletes tetap aktif.

### 5.6 Penjadwalan Manual
- Admin dapat membuat jadwal manual melalui form penciptaan jadwal di menu `Lihat Jadwal` → `Tambah Jadwal` (cek kapasitas ruangan, konflik waktu otomatis diperiksa)

---

## 6. Administrator / Developer Guide
### 6.1 Struktur Database penting (ringkasan tabel)
- `users` — akun pengguna
- `kelas` — data kelas; kolom penting: `program_studi`, `jumlah_mahasiswa`
- `dosen` — kolom penting: `program_studi` atau `perkiraan_matkul`
- `ruangan` — kolom penting: `kapasitas`, `jenis`, `prodi`
- `mata_kuliah` — referensi mata kuliah
- `jadwal` — jadwal final; kolom penting: `hari`,`jam_mulai`,`jam_selesai`,`generated_by`,`generated_run_id`

### 6.2 Services & Controllers Kritis
- `app/Services/SchedulerService.php` — algoritma Graph Coloring (generate). Jika Anda ingin men-tweak heuristik pewarnaan/waktu, beginilah tempatnya.
- `app/Services/AvailabilityService.php` — menyediakan matrix availability; jika menambah slot/custom hours/intervals, update constants dan logic.

### 6.3 Menulis & Menjalankan Tests
- Project sudah menyertakan PHPUnit tests.
- Jalankan semua test:
  - php artisan test
- Menjalankan test tertentu:
  - php artisan test --filter=HybridSchedulingTest

Tips: gunakan RefreshDatabase trait di tests untuk isolasi dan memastikan clean DB per test.

---

## 7. UI, Ornament & Interaksi (pengguna akhir)
UI dirancang futuristik (neon) — highlight features:
- Floating contact widget di kanan bawah (muncul setelah stop scrolling, menghilang saat aktif scroll) — gunakan untuk contact/help
- Matrix & loaders pada page generate/hybrid menampilkan status dan progress
- Sederet tombol sosial dan footer UMagazine di layout

---

## 8. Troubleshooting & FAQ

Q: Ada duplicate jadwal atau overlapping setelah pengaturan Generate?
A: Pastikan:
 - SchedulerService dijalankan sebagai dry-run (controller menyimpan setelah verifikasi) — controller sekarang menulis dengan `generated_by` dan `generated_run_id`.
 - Gunakan reset run untuk menghapus entries terkait run.

Q: SQL error terkait `deleted_at` atau soft delete?
A: Jalankan migrations terbaru (paling penting: migration menambahkan soft-deletes ke `jadwal` table). Jika kolom tidak ada, jalankan:

```bash
php artisan migrate --force
```

Q: Bagaimana men-debug timeline yang lambat saat generate?
A: Lihat log laravel (storage/logs/laravel.log); profiling scheduler; gunakan XDebug atau log step-by-step di SchedulerService.

---

## 9. Contact / Support / Licenses
- Support internal: support@um.ac.id
- Help Desk (UI quick): WhatsApp +62 812-3456-7890
- Official Social Media: Instagram / Twitter / Facebook / Youtube (link ada di footer)

--
Dokumentasi teknis lengkap dan referensi Hybrid Scheduling ada di `HYBRID_SCHEDULING_DOCS.md` dan `IMPLEMENTATION_SUMMARY.md` di repo.
