# AutoScheduler — Panduan Penggunaan (Untuk Pengguna)

Versi: 1.0 (2025-11-29)

Panduan singkat, jelas, dan berurutan untuk pengguna (administrator/penjadwalan) yang sehari-hari mengoperasikan antarmuka AutoScheduler.

---

## Ringkasan singkat
AutoScheduler membantu Anda membuat jadwal kuliah tanpa bentrok. Ada dua alur utama:
- Generate (Graph Coloring): jalankan generator otomatis untuk menjadwalkan banyak kelas sekaligus.
- Hybrid Scheduling: pilih slot waktu kosong pada availability matrix dan biarkan sistem mengalokasikan dosen, ruangan, dan mata kuliah untuk slot tersebut.

Panduan ini tidak menjelaskan teknis implementasi — hanya langkah praktis untuk menggunakan fitur web.

---

## 1. Cara masuk (Login)
1. Buka alamat aplikasi (contoh: http://localhost:8000) dan pilih Login.
2. Masukkan email dan password yang diberikan administrator.
3. Jika environment dev menyediakan fitur `Weak Login` (hanya untuk pengujian), Anda dapat memasukkan Nama/Email di single field dan langsung login (hanya pada mode local/testing).

Setelah berhasil login Anda akan melihat Dashboard.

---

## 2. Navigasi Utama
Bar samping kiri berisi menu utama:
- Dashboard — ringkasan statistik
- Master Data — Dosen, Kelas, Ruangan, Mata Kuliah (CRUD)
- Generate Jadwal — jalankan generator otomatis
- Hybrid Schedule — interaktif (slot → preview → confirm)
- Lihat Jadwal — lihat, edit, reset jadwal

Tip: Logo dan judul di sidebar membantu orientasi; toolbar kanan menampilkan nama pengguna dan avatar.

---

## 3. Master Data (Persiapan Sebelum Jadwal)
Untuk hasil generate yang baik, pastikan data master lengkap:
- Data Dosen: nama, NIP/NIDN, program studi
- Data Kelas: kode kelas, nama kelas, jumlah mahasiswa, program studi
- Data Ruangan: kode, nama, kapasitas, jenis, (opsional) prodi
- Mata Kuliah: kode, nama, SKS, semester

Workflow:
1. Menu → Master Data → pilih tipe (Dosen / Kelas / Ruangan / Mata Kuliah)
2. Klik "Tambah" untuk menambahkan item baru
3. Isi form lengkap lalu simpan

Catatan: data harus dimiliki oleh akun user (multi-user isolation) — pastikan Anda masuk ke akun yang benar.

---

## 4. Generate Jadwal (Graph Coloring) — cara cepat untuk membuat jadwal
Lokasi: sidebar → Generate Jadwal

Langkah praktis:
1. Pilih jurusan/prodi yang ingin di-generate (opsional). Hanya satu prodi boleh dipilih (peraturan UI terbaru) — jika ingin semua, biarkan kosong.
2. Klik "Preview" untuk melihat pembagian sementara (dry-run). Preview menampilkan jumlah jadwal yang dibuat dan daftar kelas yang di-skip.
3. Jika preview memuaskan, centang "Replace existing generated schedules" jika Anda ingin mengganti hasil generate sebelumnya — jika tidak, biarkan kosong.
4. Klik "Apply (Commit)" untuk menyimpan jadwal ke database.

Hasil:
- Jadwal akan ditulis ke tabel jadwal, dengan metadata run (generated_by & run_id). Anda dapat menggunakan fitur Reset atau Undo jika perlu.

Tip: gunakan Preview dahulu untuk menghindari perubahan yang tidak diinginkan.

---

## 5. Hybrid Scheduling — pilih slot, preview lalu confirm
Lokasi: sidebar → Hybrid Schedule

Bayangkan Anda ingin mengisi slot khusus — Hybrid Scheduling memungkinkan hal ini secara cepat dan aman.

Langkah praktis:
1. Pilih prodi (opsional) agar sistem mem-filter resources relevan.
2. Di matrix, pilih slot berwarna hijau/kuning (hijau = semua resource tersedia, kuning = beberapa resource tersedia).
3. Pilih slot → panel preview akan muncul di sisi kanan.
4. Dalam preview, Anda dapat memilih kelas (jika lebih dari satu cocok), memeriksa dosen dan ruangan yang diusulkan.
5. Jika setuju, klik "Confirm & Save". Sistem akan menyimpan jadwal dan menampilkan notifikasi sukses.

Kapan menggunakan Hybrid vs Generate:
- Gunakan Hybrid saat Anda ingin menargetkan slot waktu tertentu
- Gunakan Generate ketika ingin membuat jadwal batch untuk banyak kelas secara otomatis

---

## 6. Lihat Jadwal — memeriksa dan memodifikasi
Lokasi: sidebar → Lihat Jadwal

Fungsionalitas:
- Lihat jadwal dalam tampilan matrix atau list
- Edit atau hapus jadwal manual
- Reset generated jadwal — hapus hasil generate (soft-delete / permanent)
- Undo recent reset (jika soft-deletes aktif) — restore jadwal yang terhapus

Langkah cepat untuk menghapus run tertentu:
1. Simpan run dari halaman Generate 
2. Dari Lihat Jadwal, gunakan opsi reset run untuk menghapus jadwal yang dihasilkan oleh run tertentu
3. Gunakan tombol Undo jika ingin membatalkan

---

## 7. Penjadwalan Manual
Lokasi: Lihat Jadwal → Tambah Jadwal

Ketika menyimpan jadwal manual, sistem akan melakukan pemeriksaan dasar:
- Kapasitas ruangan cukup
- Dosen / ruangan tidak bentrok di waktu yang sama

Jika ada masalah, sistem akan memberi pesan error yang menjelaskan alasan penolakan (mis. kapasitas tidak cukup).

---

## 8. Floating Contact Widget & Footer
- Kanan-bawah halaman ada floating contact widget (Help Desk). Saat Anda scroll, widget akan menghilang; muncul singkat setelah berhenti scroll.
- Footer berisi link UMagazine, Pusat Bantuan, Term of Service dan link sosial resmi UM.

---

## 9. Tips & Best Practices
- Periksa data master sebelum running generator.
- Selalu jalankan Preview di Generate sebelum Commit.
- Gunakan fitur Reset/run untuk menghapus hasil generator lama sebelum menjalankan generate baru dengan replace flag.
- Jika Anda sering melakukan prosedur yang sama, pertimbangkan untuk menyimpan run sebagai draft dulu (fitur run draft) kemudian Apply.

---

## 10. Troubleshooting cepat (User)
Masalah umum & solusi singkat:
- "Tidak ada ruangan tersisa untuk slot ini" → Cek kapasitas ruangan; tambahkan ruangan atau pilih slot yang berbeda.
- "Dosen bentrok" → Coba pilih kelas lain atau slot alternatif.
- "Action tidak berhasil" → Cek notifikasi server / pesan error — mintalah admin melihat logs (opsional) jika tidak jelas.

Jika butuh bantuan, gunakan Help Desk (floating widget) atau email support@um.ac.id.

---

Jika Anda ingin saya menambahkan screenshot, modal bantuan interaktif, atau versi PDF dari panduan ini, beri tahu saya — saya bisa menambahkannya juga.
