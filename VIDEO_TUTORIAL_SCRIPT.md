# TUTORIAL VIDEO: Panduan Lengkap Penggunaan AutoScheduler
## Script Dialog untuk Video Tutorial

**Target Audience**: Pengguna (Admin/Staff Penjadwalan) di Chrome Browser  
**Durasi Estimasi**: 12-15 menit  
**Last Updated**: Desember 2025

---

## BAGIAN 1: PEMBUKAAN & PERSIAPAN (1-2 menit)

### Scene 1: Intro
**Backdrop**: Layar laptop menampilkan dashboard kosong atau halaman login  
**Dialog**:

> "Halo teman-teman! Saya akan menunjukkan cara menggunakan sistem AutoScheduler — aplikasi penjadwalan kuliah yang mudah dan otomatis. Sistem ini membantu kita membuat jadwal kelas tanpa bentrok, mulai dari login hingga melihat hasil jadwal yang sudah dibuat. Yuk, kita mulai!"

---

### Scene 2: Membuka Browser & Akses URL
**Aksi**: 
- Pembicara membuka Chrome browser
- Mengetik URL aplikasi (contoh: http://localhost:8000 atau domain sebenarnya)

**Dialog**:

> "Langkah pertama, buka browser Chrome Anda dan masuk ke alamat aplikasi. Di sini saya menggunakan localhost:8000 untuk demonstrasi. Jika Anda menggunakan server yang berbeda, sesuaikan URL sesuai dengan informasi yang diberikan oleh administrator."

*(Tunggu halaman load sepenuhnya)*

---

## BAGIAN 2: LOGIN (2-3 menit)

### Scene 3: Halaman Login
**Aksi**:
- Aplikasi menampilkan halaman login
- Tampilkan form dengan dua field: Email/Nama dan Password

**Dialog**:

> "Sekarang kita sudah sampai di halaman login. Anda akan melihat form dengan dua kolom: kolom pertama untuk Email atau Nama Anda, dan kolom kedua untuk password. Jika Anda belum memiliki akun, silakan hubungi administrator untuk mendapatkan kredensial akses."

---

### Scene 4: Mengisi Email/Nama
**Aksi**:
- Klik pada field email/nama
- Masukkan email atau nama pengguna (contoh: admin@university.ac.id atau nama lengkap)
- **Catatan**: Jika sistem menggunakan fitur Weak Login (development mode), cukup masukkan email/nama saja

**Dialog**:

> "Masukkan email atau nama Anda di kolom pertama. Contohnya seperti 'admin@university.ac.id' atau 'Nama Lengkap Anda'. Pastikan Anda memasukkan data yang benar sesuai dengan akun yang terdaftar di sistem."

---

### Scene 5: Mengisi Password
**Aksi**:
- Klik pada field password
- Masukkan password (untuk demo, gunakan contoh password yang diberikan)
- Jika menggunakan Weak Login, skip langkah ini

**Dialog**:

> "Sekarang masukkan password Anda di kolom kedua. Password bersifat rahasia — jika Anda lupa password, mintalah bantuan administrator untuk mereset akun Anda."

---

### Scene 6: Klik Login
**Aksi**:
- Klik tombol "Login" atau "Sign In"
- Tunggu halaman loading (tampilkan loading spinner jika ada)

**Dialog**:

> "Setelah memasukkan email dan password dengan benar, klik tombol Login. Sistem akan memverifikasi data Anda. Tunggu sebentar sampai sistem memproses login Anda."

---

### Scene 7: Sukses Login - Ke Dashboard
**Aksi**:
- Halaman redirect ke Dashboard
- Tampilkan sidebar dengan menu-menu utama
- Tunjukkan profil user di sudut kanan atas

**Dialog**:

> "Selamat! Anda telah berhasil login ke sistem AutoScheduler. Sekarang Anda akan melihat Dashboard utama dengan ringkasan statistik di tengah, dan sidebar di sebelah kiri yang berisi menu-menu navigasi. Di sudut kanan atas, Anda bisa melihat nama dan avatar profil Anda. Mari kita jelajahi menu-menu yang tersedia."

---

## BAGIAN 3: NAVIGASI & MEMAHAMI DASHBOARD (2 menit)

### Scene 8: Mengenal Sidebar & Menu
**Aksi**:
- Arahkan kursor ke sidebar sambil menunjukkan setiap menu
- Menu yang ditampilkan:
  - Dashboard
  - Master Data (Dosen, Kelas, Ruangan, Mata Kuliah)
  - Generate Jadwal
  - Hybrid Schedule
  - Lihat Jadwal

**Dialog**:

> "Di sebelah kiri layar, ada sidebar navigasi dengan menu-menu utama. Mari kita kenal satu per satu:

> **1. Dashboard** — Menampilkan ringkasan statistik, seperti jumlah dosen, ruangan, dan jadwal yang sudah dibuat.

> **2. Master Data** — Di sini Anda bisa mengelola data dasar seperti Data Dosen, Data Kelas, Data Ruangan, dan Data Mata Kuliah. Ini adalah persiapan penting sebelum membuat jadwal.

> **3. Generate Jadwal** — Fitur untuk membuat jadwal secara otomatis menggunakan sistem Graph Coloring. Cocok untuk membuat jadwal banyak kelas sekaligus.

> **4. Hybrid Schedule** — Fitur untuk memilih slot waktu tertentu dan membiarkan sistem mengalokasikan dosen, ruangan, dan mata kuliah secara otomatis. Cocok untuk penjadwalan yang lebih selektif.

> **5. Lihat Jadwal** — Menampilkan jadwal yang sudah dibuat, dengan opsi untuk melihat detail, mengedit, atau menghapus jadwal."

---

### Scene 9: Menunjukkan Dashboard Statistik
**Aksi**:
- Scroll ke area utama dashboard
- Tunjukkan card-card statistik (jumlah dosen, kelas, ruangan, jadwal, dll)

**Dialog**:

> "Area utama dashboard menampilkan beberapa card statistik penting. Misalnya, jumlah total dosen yang terdaftar, jumlah kelas, jumlah ruangan yang tersedia, dan jumlah jadwal yang sudah dihasilkan. Informasi ini membantu Anda mendapatkan gambaran umum tentang data di sistem."

---

### Scene 10: Floating Help Widget & Footer
**Aksi**:
- Scroll ke bawah halaman
- Tunjukkan floating help widget di sudut kanan bawah
- Tunjukkan footer dengan link support

**Dialog**:

> "Di sudut kanan bawah layar, ada widget Help Desk yang bisa Anda klik jika membutuhkan bantuan. Dan di bagian footer (paling bawah), ada link-link penting seperti Pusat Bantuan, Hubungi Kami, dan Term of Service. Jika Anda butuh bantuan teknis, jangan ragu untuk menggunakan fitur-fitur ini."

---

## BAGIAN 4: MASTER DATA - PERSIAPAN DATA (3-4 menit)

### Scene 11: Pentingnya Master Data
**Dialog**:

> "Sebelum kita membuat jadwal, hal penting yang harus dilakukan adalah memastikan data dasar (Master Data) sudah lengkap dan benar. Data yang dibutuhkan meliputi:

> • **Data Dosen** — Nama dosen, NIP/NIDN, dan program studi
> • **Data Kelas** — Kode kelas, nama kelas, jumlah mahasiswa, dan program studi
> • **Data Ruangan** — Kode ruangan, nama, kapasitas, dan jenis ruangan
> • **Data Mata Kuliah** — Kode mata kuliah, nama, SKS (Satuan Kredit Semester), dan semester

> Jika data ini tidak lengkap, hasil penjadwalan tidak akan optimal. Mari kita lihat cara mengelola Master Data."

---

### Scene 12: Klik Menu Master Data - Dosen
**Aksi**:
- Klik menu "Master Data" di sidebar
- Pilih submenu "Dosen" (atau biarkan sistem menampilkan pilihan)
- Halaman Master Data Dosen terbuka

**Dialog**:

> "Mari kita mulai dengan mengelola Data Dosen. Klik menu Master Data di sidebar, kemudian pilih 'Data Dosen'. Halaman akan menampilkan daftar dosen yang sudah terdaftar di sistem."

---

### Scene 13: Melihat Daftar Dosen
**Aksi**:
- Tampilkan tabel daftar dosen dengan kolom:
  - No
  - Nama
  - NIP/NIDN
  - Program Studi
  - Aksi (Edit/Hapus)
- Scroll ke kanan untuk menunjukkan semua kolom

**Dialog**:

> "Di sini Anda bisa melihat daftar lengkap semua dosen. Kolom yang ditampilkan adalah:

> • **Nama** — Nama lengkap dosen
> • **NIP/NIDN** — Nomor Induk Pegawai atau Nomor Induk Dosen Nasional
> • **Program Studi** — Prodi yang diajar oleh dosen tersebut
> • **Aksi** — Tombol untuk Edit atau Hapus data

> Jika daftar masih kosong atau data belum lengkap, kita bisa menambahkan dosen baru."

---

### Scene 14: Menambah Dosen Baru
**Aksi**:
- Klik tombol "Tambah Dosen" atau tombol dengan ikon "+" 
- Form dialog/modal atau halaman form terbuka

**Dialog**:

> "Untuk menambahkan dosen baru, klik tombol 'Tambah Dosen' di bagian atas halaman. Form untuk input data dosen akan muncul."

---

### Scene 15: Mengisi Form Dosen
**Aksi**:
- Tampilkan form dengan field-field:
  - Nama Dosen (text input)
  - NIP/NIDN (text input)
  - Program Studi (dropdown)
  - Tombol Simpan & Batal

**Dialog**:

> "Form yang muncul memiliki field-field berikut:

> **1. Nama Dosen** — Masukkan nama lengkap dosen. Contoh: Dr. Budi Santoso

> **2. NIP/NIDN** — Masukkan nomor identitas dosen. Ini penting untuk identifikasi unik. Contoh: 123456789

> **3. Program Studi** — Pilih prodi tempat dosen mengajar dari dropdown menu.

> Setelah semua field terisi, klik tombol 'Simpan' untuk menambahkan dosen ke sistem."

---

### Scene 16: Simpan & Notifikasi Sukses
**Aksi**:
- Klik tombol Simpan
- Tunggu loading
- Tampilkan notifikasi sukses (toast/alert)

**Dialog**:

> "Setelah mengklik Simpan, sistem akan memproses data Anda. Jika berhasil, Anda akan melihat notifikasi sukses dan dosen baru akan muncul di daftar. Jika ada error, sistem akan menampilkan pesan kesalahan — pastikan semua field terisi dengan benar."

---

### Scene 17: Master Data Kelas - Overview
**Aksi**:
- Klik submenu "Data Kelas" dari Master Data
- Tampilkan daftar kelas yang ada

**Dialog**:

> "Sekarang mari kita lihat Master Data Kelas. Klik submenu 'Data Kelas' untuk melihat daftar semua kelas yang terdaftar. Proses menambah kelas baru serupa dengan menambah dosen — klik 'Tambah Kelas' dan isi form dengan:

> • **Kode Kelas** — Identifier unik kelas. Contoh: IF-101
> • **Nama Kelas** — Nama lengkap kelas. Contoh: Kelas A Informatika 2023
> • **Jumlah Mahasiswa** — Berapa banyak mahasiswa di kelas ini
> • **Program Studi** — Prodi yang dimiliki kelas ini

> Jumlah mahasiswa penting karena sistem akan memastikan kapasitas ruangan cukup saat membuat jadwal."

---

### Scene 18: Master Data Ruangan
**Aksi**:
- Klik submenu "Data Ruangan"
- Tampilkan daftar ruangan

**Dialog**:

> "Berikutnya adalah Master Data Ruangan. Di sini Anda bisa kelola daftar ruangan yang tersedia untuk penjadwalan. Field yang perlu diisi adalah:

> • **Kode Ruangan** — Identifier ruangan. Contoh: R-101
> • **Nama Ruangan** — Nama atau lokasi ruangan. Contoh: Ruang A Lantai 1
> • **Kapasitas** — Berapa banyak mahasiswa yang bisa duduk di ruangan ini
> • **Jenis Ruangan** — Tipe ruangan, misalnya Lab, Kelas, Auditorium, dll

> Informasi kapasitas sangat penting karena sistem akan otomatis mengecek apakah kapasitas ruangan cukup untuk menampung jumlah mahasiswa di kelas yang dijadwalkan."

---

### Scene 19: Master Data Mata Kuliah
**Aksi**:
- Klik submenu "Data Mata Kuliah"
- Tampilkan daftar mata kuliah

**Dialog**:

> "Yang terakhir adalah Master Data Mata Kuliah. Di sini Anda mengelola semua mata kuliah yang ditawarkan. Field yang perlu diisi:

> • **Kode Mata Kuliah** — Identifier unik. Contoh: IF-101
> • **Nama Mata Kuliah** — Nama lengkap. Contoh: Pemrograman Dasar
> • **SKS** — Satuan Kredit Semester (1-6 SKS)
> • **Semester** — Semester berapa mata kuliah ini ditawarkan (1-8)

> Setelah semua master data lengkap dan benar, kita bisa lanjut ke proses penjadwalan. Mari kita coba fitur Generate Jadwal terlebih dahulu."

---

## BAGIAN 5: GENERATE JADWAL (3-4 menit)

### Scene 20: Penjelasan Generate Jadwal
**Dialog**:

> "Sekarang kita masuk ke fitur Generate Jadwal. Ini adalah fitur untuk membuat jadwal secara otomatis menggunakan algoritma Graph Coloring. Sistem akan secara cerdas membagi kelas ke slot waktu yang berbeda sehingga tidak ada bentrok antara:

> • Dosen — Satu dosen tidak bisa mengajar di dua tempat sekaligus
> • Ruangan — Satu ruangan tidak bisa dipakai untuk dua kelas sekaligus
> • Kelas — Satu kelas tidak bisa ada di dua tempat sekaligus

> Fitur ini sangat berguna jika Anda ingin membuat jadwal untuk banyak kelas sekaligus dalam hitungan detik. Mari kita coba."

---

### Scene 21: Klik Menu Generate Jadwal
**Aksi**:
- Klik menu "Generate Jadwal" di sidebar

**Dialog**:

> "Klik menu 'Generate Jadwal' di sidebar untuk membuka halaman generator."

---

### Scene 22: Halaman Generate Jadwal - Tampilan Form
**Aksi**:
- Halaman Generate Jadwal terbuka
- Tampilkan form dengan field:
  - Pilihan Program Studi (dropdown/checkboxes)
  - Tombol Preview
  - Checkbox "Replace existing generated schedules"
  - Tombol Apply (Commit)

**Dialog**:

> "Halaman Generate Jadwal menampilkan form dengan beberapa opsi:

> **1. Pilih Program Studi** — Anda bisa memilih satu prodi spesifik, atau biarkan kosong untuk generate semua prodi. Jika Anda hanya ingin membuat jadwal untuk prodi Informatika saja, pilih dari dropdown.

> **2. Preview** — Tombol ini untuk melihat hasil penjadwalan terlebih dahulu tanpa menyimpannya ke database (dry-run). Sangat berguna untuk pengecekan sebelum commit.

> **3. Replace Existing** — Jika Anda pernah generate sebelumnya dan ingin menggantikan jadwal lama, centang opsi ini. Jika tidak, biarkan kosong untuk menambah jadwal baru.

> **4. Apply (Commit)** — Tombol ini untuk menyimpan jadwal yang sudah di-preview ke database secara permanen."

---

### Scene 23: Memilih Program Studi (Opsional)
**Aksi**:
- Klik dropdown Program Studi
- Tampilkan pilihan (misal: Informatika, Sistem Informasi, Teknik Informatika)
- Pilih satu prodi (atau biarkan kosong untuk semua)

**Dialog**:

> "Mari kita pilih satu program studi untuk di-generate. Klik dropdown dan pilih, misalnya, 'Informatika'. Atau jika Anda ingin generate jadwal untuk semua prodi sekaligus, cukup biarkan field ini kosong. Untuk contoh kali ini, saya akan memilih 'Informatika'."

---

### Scene 24: Klik Preview
**Aksi**:
- Klik tombol "Preview"
- Tunggu proses (tampilkan loading spinner)

**Dialog**:

> "Sekarang klik tombol 'Preview' untuk melihat bagaimana sistem akan menjadwalkan kelas-kelas di prodi Informatika. Sistem akan menjalankan algoritma dan menampilkan hasil tanpa menyimpan ke database dulu."

---

### Scene 25: Hasil Preview
**Aksi**:
- Preview berhasil selesai
- Tampilkan hasil preview dengan informasi:
  - Total jadwal yang berhasil dibuat
  - Daftar kelas yang berhasil dijadwalkan
  - Daftar kelas yang di-skip (jika ada)
  - Alasan skip (misal: ruangan tidak tersedia)

**Dialog**:

> "Hasil preview menunjukkan:

> • **Total Jadwal Berhasil** — Sistem berhasil membuat jadwal untuk X kelas
> • **Kelas yang Berhasil Dijadwalkan** — Daftar kelas dengan detail waktu, dosen, ruangan
> • **Kelas yang Di-skip** — Jika ada kelas yang tidak bisa dijadwalkan, akan ditampilkan di sini dengan alasan mengapa (misal karena tidak ada ruangan yang cukup kapasitasnya, atau konflik jadwal dosen)

> Jika Anda puas dengan hasil preview, kita bisa lanjut ke step berikutnya untuk menyimpan jadwal ini."

---

### Scene 26: Memeriksa Hasil Preview
**Aksi**:
- Scroll melalui hasil preview
- Tunjukkan contoh jadwal yang dibuat (kelas, waktu, dosen, ruangan)
- Tunjukkan kelas yang di-skip (jika ada)

**Dialog**:

> "Mari kita lihat detail hasil preview. Setiap baris menampilkan satu jadwal dengan informasi:

> • **Kelas** — Nama kelas yang dijadwalkan
> • **Mata Kuliah** — Mata kuliah apa yang diajarkan
> • **Dosen** — Siapa dosen pengampu
> • **Ruangan** — Di ruangan mana
> • **Hari & Waktu** — Jadwal kapan (Senin jam 08:00-10:00, misalnya)

> Jika hasil terlihat bagus dan tidak ada konflik, kita bisa lanjut menyimpannya. Jika ada masalah, kita bisa kembali ke Master Data untuk menyesuaikan data yang ada."

---

### Scene 27: Centang Replace (Opsional)
**Aksi**:
- Kembali ke form
- Jika ingin mengganti jadwal lama, centang checkbox "Replace existing generated schedules"

**Dialog**:

> "Sebelum menyimpan, ada opsi 'Replace existing generated schedules'. Opsi ini digunakan jika Anda sudah pernah generate jadwal sebelumnya dan ingin menggantikannya dengan yang baru. Untuk contoh ini, saya akan membiarkannya unchecked, artinya jadwal baru akan ditambahkan tanpa menghapus yang lama."

---

### Scene 28: Klik Apply (Commit)
**Aksi**:
- Klik tombol "Apply (Commit)"
- Tunggu loading

**Dialog**:

> "Sekarang klik tombol 'Apply (Commit)' untuk menyimpan jadwal yang sudah di-preview ke database. Sistem akan memproses dan menyimpan setiap jadwal."

---

### Scene 29: Notifikasi Sukses Apply
**Aksi**:
- Tampilkan notifikasi sukses
- Hitung berapa jadwal yang disimpan

**Dialog**:

> "Selamat! Jadwal berhasil disimpan ke sistem. Notifikasi akan menampilkan berapa banyak jadwal yang berhasil disimpan. Sekarang jadwal sudah tersimpan dan bisa dilihat di halaman 'Lihat Jadwal'. Mari kita verifikasi dengan membuka halaman tersebut."

---

## BAGIAN 6: HYBRID SCHEDULING (2-3 menit)

### Scene 30: Penjelasan Hybrid Scheduling
**Dialog**:

> "Selain Generate Jadwal yang otomatis, sistem juga menyediakan fitur Hybrid Scheduling. Ini adalah fitur yang lebih interaktif dan fleksibel.

> Dengan Hybrid Scheduling, Anda bisa:
> 1. Lihat matriks ketersediaan slot waktu (hari dan jam)
> 2. Pilih slot waktu tertentu yang kosong (hijau = semua resource tersedia, kuning = beberapa tersedia)
> 3. Sistem akan otomatis merekomendasikan dosen, ruangan, dan kelas yang cocok untuk slot tersebut
> 4. Anda tinggal confirm untuk menyimpan jadwal

> Ini sangat berguna saat Anda ingin menargetkan slot khusus atau melakukan penjadwalan manual dengan bantuan otomatis."

---

### Scene 31: Klik Menu Hybrid Schedule
**Aksi**:
- Klik menu "Hybrid Schedule" di sidebar

**Dialog**:

> "Mari kita coba fitur Hybrid Schedule. Klik menu 'Hybrid Schedule' di sidebar."

---

### Scene 32: Halaman Hybrid Schedule - Matriks Ketersediaan
**Aksi**:
- Halaman terbuka menampilkan:
  - Dropdown pilih Program Studi (opsional)
  - Matriks dengan baris = hari (Senin-Jumat) dan kolom = waktu (08:00-17:00)
  - Warna sel: hijau (semua resource tersedia), kuning (beberapa tersedia), merah (tidak ada yang tersedia)

**Dialog**:

> "Halaman Hybrid Schedule menampilkan matriks ketersediaan. Baris menunjukkan hari-hari dalam seminggu (Senin-Jumat), dan kolom menunjukkan slot waktu (08:00-10:00, 10:00-12:00, 13:00-15:00, 15:00-17:00, dll).

> Warna setiap sel menunjukkan ketersediaan resource:
> • **Hijau** — Semua resource (dosen, ruangan, kelas) tersedia di slot ini
> • **Kuning** — Beberapa resource tersedia, mungkin ada yang sudah ter-booking
> • **Merah** — Tidak ada resource yang tersedia; slot ini sudah penuh

> Anda hanya bisa memilih slot berwarna hijau atau kuning. Mari kita pilih satu slot."

---

### Scene 33: Pilih Program Studi (Opsional)
**Aksi**:
- Klik dropdown Program Studi
- Pilih satu prodi (misal: Informatika) untuk mem-filter resource

**Dialog**:

> "Untuk mempersempit pilihan, kita bisa memilih program studi tertentu. Klik dropdown dan pilih 'Informatika'. Sistem akan mem-filter hanya resource (dosen, kelas, ruangan) yang relevan dengan prodi Informatika."

---

### Scene 34: Pilih Slot Waktu
**Aksi**:
- Arahkan kursor ke salah satu sel hijau di matriks
- Klik sel tersebut (misal: Senin, 10:00-12:00)

**Dialog**:

> "Sekarang mari kita pilih satu slot waktu untuk dijadwalkan. Saya akan memilih slot Senin jam 10:00-12:00 yang berwarna hijau. Klik pada sel tersebut."

---

### Scene 35: Panel Preview Muncul
**Aksi**:
- Di sebelah kanan, panel preview muncul menampilkan:
  - Slot waktu yang dipilih (Senin, 10:00-12:00)
  - Dropdown untuk memilih Kelas
  - Informasi Dosen yang direkomendasikan
  - Informasi Ruangan yang direkomendasikan
  - Tombol "Confirm & Save"

**Dialog**:

> "Setelah memilih slot, panel preview muncul di sebelah kanan layar. Panel ini menampilkan:

> • **Slot yang Dipilih** — Waktu yang Anda pilih (Senin, 10:00-12:00)
> • **Dropdown Kelas** — Daftar kelas yang bisa dijadwalkan di slot ini
> • **Dosen Direkomendasikan** — Sistem otomatis memilih dosen yang cocok berdasarkan ketersediaan
> • **Ruangan Direkomendasikan** — Sistem otomatis memilih ruangan dengan kapasitas yang cukup

> Anda bisa mengubah pilihan kelas jika ingin, dan sistem akan otomatis menyesuaikan rekomendasi dosen dan ruangan."

---

### Scene 36: Memilih Kelas (Opsional)
**Aksi**:
- Klik dropdown Kelas
- Tampilkan daftar kelas yang tersedia
- Pilih satu kelas (misal: Kelas A IF-201)

**Dialog**:

> "Di dropdown Kelas, Anda bisa memilih kelas mana yang ingin dijadwalkan di slot ini. Sistem sudah memfilter hanya kelas-kelas yang belum punya jadwal atau mata kuliah di slot ini. Pilih satu kelas, misalnya 'Kelas A Informatika 2023'."

---

### Scene 37: Verifikasi Rekomendasi
**Aksi**:
- Tampilkan rekomendasi dosen dan ruangan yang muncul
- Tunjukkan bahwa informasi sudah lengkap dan valid

**Dialog**:

> "Setelah memilih kelas, sistem otomatis merekomendasikan:

> • **Dosen** — Dr. Budi Santoso (dari Master Data, sudah diverifikasi tidak bentrok)
> • **Ruangan** — Ruang A Lantai 1, Kapasitas 40 (cukup untuk 35 mahasiswa di kelas ini)
> • **Mata Kuliah** — Pemrograman Dasar (sesuai kelas dan dosen)

> Jika semua informasi sudah benar dan Anda setuju, klik tombol 'Confirm & Save'."

---

### Scene 38: Klik Confirm & Save
**Aksi**:
- Klik tombol "Confirm & Save"
- Tunggu loading

**Dialog**:

> "Sekarang klik tombol 'Confirm & Save' untuk menyimpan jadwal ini ke database. Sistem akan melakukan validasi akhir sebelum menyimpan."

---

### Scene 39: Notifikasi Sukses & Pembaruan Matriks
**Aksi**:
- Tampilkan notifikasi sukses
- Matriks di-update; sel yang tadinya hijau/kuning berubah menjadi merah (sudah dibooking)

**Dialog**:

> "Selamat! Jadwal berhasil disimpan. Matriks akan otomatis ter-update — slot yang tadinya hijau sekarang berubah menjadi warna yang berbeda karena resource sudah terpakai. Anda bisa terus memilih slot lain untuk menambah jadwal, atau berhenti di sini."

---

## BAGIAN 7: LIHAT JADWAL, EDIT, RESET (2-3 menit)

### Scene 40: Penjelasan Lihat Jadwal
**Dialog**:

> "Sekarang mari kita lihat jadwal yang sudah kita buat dari fitur Generate dan Hybrid Schedule. Fitur 'Lihat Jadwal' menampilkan semua jadwal Anda dengan opsi untuk melihat detail, mengedit, atau menghapus. Mari kita buka halaman tersebut."

---

### Scene 41: Klik Menu Lihat Jadwal
**Aksi**:
- Klik menu "Lihat Jadwal" di sidebar

**Dialog**:

> "Klik menu 'Lihat Jadwal' di sidebar untuk membuka halaman daftar jadwal."

---

### Scene 42: Halaman Lihat Jadwal - Tampilan List
**Aksi**:
- Halaman terbuka menampilkan:
  - Dropdown filter (Program Studi, Hari, dll)
  - Tabel dengan kolom: No, Kelas, Mata Kuliah, Dosen, Ruangan, Hari, Waktu, Aksi
  - Tombol "Tambah Jadwal"
  - Tombol atau menu untuk Reset/Undo

**Dialog**:

> "Halaman Lihat Jadwal menampilkan daftar lengkap semua jadwal yang sudah dibuat — baik dari Generate Jadwal maupun Hybrid Schedule. Setiap baris menampilkan:

> • **Kelas** — Nama kelas
> • **Mata Kuliah** — Mata kuliah yang diajarkan
> • **Dosen** — Dosen pengampu
> • **Ruangan** — Lokasi kelas
> • **Hari & Waktu** — Jadwal hari dan jam
> • **Aksi** — Tombol Edit, Hapus, atau Detail

> Anda juga bisa memfilter jadwal berdasarkan Program Studi, Hari, atau kriteria lainnya menggunakan dropdown di atas."

---

### Scene 43: Mencari Jadwal Spesifik
**Aksi**:
- Gunakan filter untuk mencari jadwal tertentu
- Misal: filter Program Studi = "Informatika", Hari = "Senin"

**Dialog**:

> "Jika ingin mencari jadwal spesifik, gunakan dropdown filter. Misalnya, saya ingin melihat hanya jadwal Informatika pada hari Senin. Klik dropdown Program Studi, pilih 'Informatika', lalu klik dropdown Hari, pilih 'Senin'. Tabel akan otomatis ter-update menampilkan hanya jadwal yang sesuai filter."

---

### Scene 44: Melihat Detail Jadwal
**Aksi**:
- Klik tombol "Detail" atau "Lihat" pada salah satu jadwal
- Panel atau modal terbuka menampilkan informasi lengkap:
  - Kelas
  - Mata Kuliah
  - Dosen
  - Ruangan
  - Hari & Waktu
  - Kapasitas vs Jumlah Mahasiswa
  - Tanggal dibuat & dimodifikasi

**Dialog**:

> "Untuk melihat detail lengkap satu jadwal, klik tombol 'Detail'. Modal atau panel akan menampilkan semua informasi jadwal tersebut, termasuk kapasitas ruangan vs jumlah mahasiswa di kelas (untuk verifikasi bahwa ruangan cukup besar)."

---

### Scene 45: Mengedit Jadwal
**Aksi**:
- Klik tombol "Edit" pada salah satu jadwal
- Form edit terbuka dengan field yang bisa dimodifikasi:
  - Dosen
  - Ruangan
  - Waktu
  - Tombol Simpan & Batal

**Dialog**:

> "Jika Anda ingin mengubah jadwal (misal: mengganti dosen, ruangan, atau waktu), klik tombol 'Edit'. Form akan terbuka dan Anda bisa mengubah data yang ada. Pastikan perubahan tidak menimbulkan bentrok — sistem akan memberitahu jika ada masalah. Setelah selesai, klik 'Simpan'."

---

### Scene 46: Menghapus Jadwal Manual
**Aksi**:
- Klik tombol "Hapus" pada jadwal
- Konfirmasi dialog muncul

**Dialog**:

> "Untuk menghapus satu jadwal, klik tombol 'Hapus'. Sistem akan meminta konfirmasi sebelum menghapus, untuk mencegah penghapusan yang tidak sengaja."

---

### Scene 47: Fitur Reset & Undo
**Aksi**:
- Scroll ke atas halaman atau cari tombol Reset/Undo
- Tampilkan menu opsi:
  - Reset Jadwal Run (hapus jadwal dari satu run tertentu)
  - Reset Semua (hapus semua jadwal user)
  - Undo (restore jadwal yang terhapus)

**Dialog**:

> "Di halaman Lihat Jadwal, ada fitur penting untuk reset dan undo:

> • **Reset Run** — Jika Anda ingin menghapus semua jadwal yang dihasilkan dari satu kali Generate (satu run), gunakan opsi ini. Sistem akan menampilkan daftar run yang tersedia.

> • **Reset Semua** — Menghapus semua jadwal Anda (gunakan dengan hati-hati!).

> • **Undo** — Jika Anda baru saja melakukan reset dan ingin membatalkannya, fitur Undo akan restore jadwal yang terhapus (selama soft-delete masih aktif di sistem)."

---

### Scene 48: Menjalankan Reset Run
**Aksi**:
- Klik opsi "Reset Run"
- Daftar run terbuka menampilkan:
  - Tanggal run
  - Jumlah jadwal yang dibuat
  - Tombol Reset untuk setiap run

**Dialog**:

> "Untuk menghapus jadwal dari satu run tertentu (misal: generate yang Anda jalankan tadi), klik 'Reset Run'. Sistem akan menampilkan daftar semua run yang Anda jalankan. Pilih run yang ingin dihapus, lalu klik tombol reset. Jadwal dari run tersebut akan dihapus."

---

### Scene 49: Menggunakan Undo
**Aksi**:
- Setelah melakukan reset, klik opsi "Undo"
- Jadwal yang terhapus akan di-restore

**Dialog**:

> "Jika Anda menyesal setelah menghapus jadwal, Anda bisa menggunakan fitur Undo untuk mengembalikannya. Klik opsi 'Undo' dan jadwal yang terhapus akan di-restore (dengan syarat soft-delete masih aktif dan tidak terlalu lama sejak penghapusan)."

---

### Scene 50: Tambah Jadwal Manual
**Aksi**:
- Klik tombol "Tambah Jadwal"
- Form untuk menambah jadwal baru terbuka

**Dialog**:

> "Anda juga bisa menambah jadwal manual tanpa menggunakan fitur Generate atau Hybrid Schedule. Klik tombol 'Tambah Jadwal', lalu isi form dengan:

> • **Kelas** — Pilih kelas yang ingin dijadwalkan
> • **Mata Kuliah** — Pilih mata kuliah
> • **Dosen** — Pilih dosen pengampu
> • **Ruangan** — Pilih ruangan
> • **Hari & Waktu** — Pilih hari dan jam pelajaran

> Sistem akan melakukan validasi otomatis:
> - Cek kapasitas ruangan (apakah cukup untuk jumlah mahasiswa di kelas)
> - Cek konflik dosen (apakah dosen tidak bentrok di waktu yang sama)
> - Cek konflik ruangan (apakah ruangan tidak digunakan untuk kelas lain di waktu yang sama)

> Jika semua validasi berhasil, jadwal akan tersimpan. Jika ada masalah, sistem akan menampilkan pesan error yang jelas."

---

## BAGIAN 8: PENUTUP & TIPS (1-2 menit)

### Scene 51: Ringkasan Fitur Utama
**Dialog**:

> "Sekarang kita sudah melalui semua fitur utama sistem AutoScheduler:

> **1. Master Data** — Persiapkan data dosen, kelas, ruangan, dan mata kuliah
> **2. Generate Jadwal** — Buat jadwal otomatis untuk banyak kelas sekaligus
> **3. Hybrid Schedule** — Pilih slot waktu tertentu dan biarkan sistem mengalokasikan resource
> **4. Lihat Jadwal** — Lihat, edit, hapus, dan manage semua jadwal
> **5. Reset & Undo** — Kelola riwayat jadwal dan kembalikan yang terhapus jika perlu

> Dengan fitur-fitur ini, Anda bisa membuat penjadwalan kuliah yang kompleks dengan mudah dan cepat, tanpa bentrok, dan tanpa ribet."

---

### Scene 52: Tips & Best Practices
**Dialog**:

> "Beberapa tips untuk hasil penjadwalan yang optimal:

> **Tips 1: Persiapkan Master Data dengan Baik**
> Sebelum generate, pastikan data dosen, kelas, ruangan, dan mata kuliah sudah lengkap dan benar. Data yang tidak lengkap akan menyebabkan banyak kelas yang tidak bisa dijadwalkan (di-skip).

> **Tips 2: Selalu Gunakan Preview Terlebih Dahulu**
> Sebelum menyimpan hasil generate, selalu klik 'Preview' dulu untuk melihat hasilnya. Ini membantu Anda mendeteksi masalah sebelum data tersimpan ke database.

> **Tips 3: Gunakan Replace dengan Hati-hati**
> Jika centang 'Replace existing generated schedules', jadwal lama akan dihapus. Pastikan Anda benar-benar ingin menggantikan jadwal yang ada.

> **Tips 4: Hybrid Schedule untuk Slot Khusus**
> Gunakan Hybrid Schedule ketika Anda ingin menargetkan slot waktu tertentu atau melakukan fine-tuning pada hasil generate.

> **Tips 5: Backup Data Penting**
> Sebelum melakukan operasi besar (misal reset semua), pertimbangkan untuk backup data atau catat hasilnya terlebih dahulu.

> **Tips 6: Gunakan Filter untuk Navigasi Cepat**
> Di halaman Lihat Jadwal, gunakan filter untuk mencari jadwal spesifik dengan cepat."

---

### Scene 53: Troubleshooting Cepat
**Dialog**:

> "Jika Anda mengalami masalah, berikut beberapa solusi cepat:

> **Masalah 1: 'Tidak ada ruangan tersisa untuk slot ini'**
> Artinya, semua ruangan sudah penuh di slot itu. Solusi:
> - Cek kapasitas ruangan — apakah ruangan cukup besar?
> - Tambahkan ruangan baru dari Master Data
> - Atau pilih slot waktu alternatif

> **Masalah 2: 'Dosen bentrok'**
> Dosen sudah punya jadwal di slot yang sama. Solusi:
> - Pilih kelas lain atau slot alternatif
> - Atau ganti dosen dengan yang lain

> **Masalah 3: 'Kelas sudah punya mata kuliah di slot ini'**
> Kelas sudah dijadwalkan untuk mata kuliah lain di waktu yang sama. Solusi:
> - Pilih slot waktu yang berbeda
> - Atau pilih kelas yang lain

> **Masalah 4: Login gagal atau lupa password**
> Hubungi administrator untuk reset akun atau reset password."

---

### Scene 54: Sumber Bantuan & Support
**Dialog**:

> "Jika Anda butuh bantuan lebih lanjut:

> **1. Help Desk Widget** — Klik ikon Help Desk di sudut kanan bawah halaman untuk menghubungi tim support.

> **2. Pusat Bantuan** — Klik link 'Pusat Bantuan' di footer untuk melihat FAQ dan panduan lebih detail.

> **3. Email Support** — Kirim email ke support@university.ac.id jika masalah Anda tidak bisa diatasi melalui help desk.

> **4. Video Tutorial** — Tonton video tutorial lainnya di channel resmi kami untuk mempelajari fitur-fitur lebih lanjut.

> **5. Administrator** — Hubungi administrator sistem jika ada masalah teknis yang serius atau butuh reset data."

---

### Scene 55: Closing
**Dialog**:

> "Terima kasih telah menonton tutorial AutoScheduler. Semoga panduan ini membantu Anda dalam menggunakan sistem penjadwalan kuliah yang cerdas dan efisien. Dengan AutoScheduler, Anda bisa menghemat waktu dan mengurangi kesalahan dalam pembuatan jadwal kuliah.

> Jika ada pertanyaan, saran, atau feedback, jangan ragu untuk menghubungi tim support kami. Selamat menggunakan AutoScheduler, dan semoga penjadwalan kuliah Anda lancar tanpa bentrok!

> Sampai jumpa di video tutorial berikutnya. Bye bye!"

---

## PANDUAN TEKNIS UNTUK PEMBUAT VIDEO

### Recording Setup
- **Browser**: Google Chrome (terbaru)
- **Resolution**: 1920x1080 (Full HD) atau minimal 1280x720
- **Zoom Level**: 100% atau 110% untuk keterbacaan
- **Sound**: Gunakan microphone berkualitas dengan noise reduction

### Recording Tips
1. **Slow Down Navigation**: Navigasi dengan agak lambat sehingga penonton bisa mengikuti dengan baik
2. **Highlight Penting**: Gunakan cursor pointer atau highlight untuk menunjukkan elemen yang sedang dibahas
3. **Pause Sejenak**: Pause sebentar di antara scene untuk memberi waktu penonton memahami
4. **Gunakan Examples Nyata**: Gunakan data contoh yang realistis, bukan data dummy yang tidak masuk akal
5. **Test Sebelumnya**: Test semua scenario yang akan di-record sebelum merekam (pastikan aplikasi running, data tersedia)

### Post-Production Editing
- **Subtitle**: Tambahkan subtitle dalam Bahasa Indonesia
- **Background Music**: Gunakan background music yang ringan & tidak mengganggu
- **Transitions**: Gunakan transition sederhana antar scene
- **Text Overlay**: Tambahkan text overlay untuk highlight poin penting
- **Zoom**: Gunakan zoom in pada elemen detail yang perlu dilihat

### Scene Duration Guidance
- Intro: 1 menit
- Login: 1-2 menit
- Navigasi Dashboard: 1-2 menit
- Master Data: 2-3 menit
- Generate Jadwal: 3-4 menit
- Hybrid Schedule: 2-3 menit
- Lihat Jadwal: 2-3 menit
- Tips & Troubleshooting: 1-2 menit
- Closing: 1 menit

**Total: 14-20 menit**

---

## CHECKLIST SEBELUM RECORDING

- [ ] Aplikasi sudah running (php artisan serve)
- [ ] Database sudah ada data master (dosen, kelas, ruangan, mata kuliah)
- [ ] Sudah login dengan akun yang tepat
- [ ] Browser dalam full screen (F11) jika perlu
- [ ] Microphone dan audio recorder sudah siap
- [ ] Test recording audio kualitas sudah bagus (tidak ada background noise)
- [ ] Aplikasi responsif dan tidak lag saat recording
- [ ] URL aplikasi sudah dicatat (jika perlu menampilkan di slide intro)

---

## NOTES UNTUK FUTURE IMPROVEMENTS

1. **Interactive Elements**: Jika sistem support, tambahkan tooltip atau modal help yang muncul otomatis untuk pengguna baru
2. **Localization**: Siapkan versi tutorial dalam bahasa Inggris untuk pengguna internasional
3. **Playlist**: Buat playlist tutorial di YouTube dengan urutan: Intro → Login → Master Data → Generate → Hybrid → View & Reset → Tips
4. **Live Demo**: Pertimbangkan untuk membuat live demo session (Q&A session) setelah video tutorial di-publish

---

**End of Script**

Dibuat: Desember 2025  
Versi: 1.0
