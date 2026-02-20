# DIALOG SCRIPT AUTscheduler VIDEO TUTORIAL
## Script Dialog Siap Baca untuk Pembicara

---

## BAGIAN 1: PEMBUKAAN & PERSIAPAN

### [1.1] INTRO
> "Halo teman-teman! Saya akan menunjukkan cara menggunakan sistem AutoScheduler — aplikasi penjadwalan kuliah yang mudah dan otomatis. Sistem ini membantu kita membuat jadwal kelas tanpa bentrok, mulai dari login hingga melihat hasil jadwal yang sudah dibuat. Yuk, kita mulai!"

---

### [1.2] MEMBUKA BROWSER & AKSES URL
> "Langkah pertama, buka browser Chrome Anda dan masuk ke alamat aplikasi. Di sini saya menggunakan localhost:8000 untuk demonstrasi. Jika Anda menggunakan server yang berbeda, sesuaikan URL sesuai dengan informasi yang diberikan oleh administrator."

---

## BAGIAN 2: LOGIN

### [2.1] HALAMAN LOGIN
> "Sekarang kita sudah sampai di halaman login. Anda akan melihat form dengan dua kolom: kolom pertama untuk Email atau Nama Anda, dan kolom kedua untuk password. Jika Anda belum memiliki akun, silakan hubungi administrator untuk mendapatkan kredensial akses."

---

### [2.2] MENGISI EMAIL/NAMA
> "Masukkan email atau nama Anda di kolom pertama. Contohnya seperti 'admin@university.ac.id' atau 'Nama Lengkap Anda'. Pastikan Anda memasukkan data yang benar sesuai dengan akun yang terdaftar di sistem."

---

### [2.3] MENGISI PASSWORD
> "Sekarang masukkan password Anda di kolom kedua. Password bersifat rahasia — jika Anda lupa password, mintalah bantuan administrator untuk mereset akun Anda."

---

### [2.4] KLIK LOGIN
> "Setelah memasukkan email dan password dengan benar, klik tombol Login. Sistem akan memverifikasi data Anda. Tunggu sebentar sampai sistem memproses login Anda."

---

### [2.5] SUKSES LOGIN - KE DASHBOARD
> "Selamat! Anda telah berhasil login ke sistem AutoScheduler. Sekarang Anda akan melihat Dashboard utama dengan ringkasan statistik di tengah, dan sidebar di sebelah kiri yang berisi menu-menu navigasi. Di sudut kanan atas, Anda bisa melihat nama dan avatar profil Anda. Mari kita jelajahi menu-menu yang tersedia."

---

## BAGIAN 3: NAVIGASI & MEMAHAMI DASHBOARD

### [3.1] MENGENAL SIDEBAR & MENU
> "Di sebelah kiri layar, ada sidebar navigasi dengan menu-menu utama. Mari kita kenal satu per satu:
>
> **1. Dashboard** — Menampilkan ringkasan statistik, seperti jumlah dosen, ruangan, dan jadwal yang sudah dibuat.
>
> **2. Master Data** — Di sini Anda bisa mengelola data dasar seperti Data Dosen, Data Kelas, Data Ruangan, dan Data Mata Kuliah. Ini adalah persiapan penting sebelum membuat jadwal.
>
> **3. Generate Jadwal** — Fitur untuk membuat jadwal secara otomatis menggunakan sistem Graph Coloring. Cocok untuk membuat jadwal banyak kelas sekaligus.
>
> **4. Hybrid Schedule** — Fitur untuk memilih slot waktu tertentu dan membiarkan sistem mengalokasikan dosen, ruangan, dan mata kuliah secara otomatis. Cocok untuk penjadwalan yang lebih selektif.
>
> **5. Lihat Jadwal** — Menampilkan jadwal yang sudah dibuat, dengan opsi untuk melihat detail, mengedit, atau menghapus jadwal."

---

### [3.2] MENUNJUKKAN DASHBOARD STATISTIK
> "Area utama dashboard menampilkan beberapa card statistik penting. Misalnya, jumlah total dosen yang terdaftar, jumlah kelas, jumlah ruangan yang tersedia, dan jumlah jadwal yang sudah dihasilkan. Informasi ini membantu Anda mendapatkan gambaran umum tentang data di sistem."

---

### [3.3] FLOATING HELP WIDGET & FOOTER
> "Di sudut kanan bawah layar, ada widget Help Desk yang bisa Anda klik jika membutuhkan bantuan. Dan di bagian footer (paling bawah), ada link-link penting seperti Pusat Bantuan, Hubungi Kami, dan Term of Service. Jika Anda butuh bantuan teknis, jangan ragu untuk menggunakan fitur-fitur ini."

---

## BAGIAN 4: MASTER DATA - PERSIAPAN DATA

### [4.1] PENTINGNYA MASTER DATA
> "Sebelum kita membuat jadwal, hal penting yang harus dilakukan adalah memastikan data dasar (Master Data) sudah lengkap dan benar. Data yang dibutuhkan meliputi:
>
> • **Data Dosen** — Nama dosen, NIP/NIDN, dan program studi
> • **Data Kelas** — Kode kelas, nama kelas, jumlah mahasiswa, dan program studi
> • **Data Ruangan** — Kode ruangan, nama, kapasitas, dan jenis ruangan
> • **Data Mata Kuliah** — Kode mata kuliah, nama, SKS (Satuan Kredit Semester), dan semester
>
> Jika data ini tidak lengkap, hasil penjadwalan tidak akan optimal. Mari kita lihat cara mengelola Master Data."

---

### [4.2] KLIK MENU MASTER DATA - DOSEN
> "Mari kita mulai dengan mengelola Data Dosen. Klik menu Master Data di sidebar, kemudian pilih 'Data Dosen'. Halaman akan menampilkan daftar dosen yang sudah terdaftar di sistem."

---

### [4.3] MELIHAT DAFTAR DOSEN
> "Di sini Anda bisa melihat daftar lengkap semua dosen. Kolom yang ditampilkan adalah:
>
> • **Nama** — Nama lengkap dosen
> • **NIP/NIDN** — Nomor Induk Pegawai atau Nomor Induk Dosen Nasional
> • **Program Studi** — Prodi yang diajar oleh dosen tersebut
> • **Aksi** — Tombol untuk Edit atau Hapus data
>
> Jika daftar masih kosong atau data belum lengkap, kita bisa menambahkan dosen baru."

---

### [4.4] MENAMBAH DOSEN BARU
> "Untuk menambahkan dosen baru, klik tombol 'Tambah Dosen' di bagian atas halaman. Form untuk input data dosen akan muncul."

---

### [4.5] MENGISI FORM DOSEN
> "Form yang muncul memiliki field-field berikut:
>
> **1. Nama Dosen** — Masukkan nama lengkap dosen. Contoh: Dr. Budi Santoso
>
> **2. NIP/NIDN** — Masukkan nomor identitas dosen. Ini penting untuk identifikasi unik. Contoh: 123456789
>
> **3. Program Studi** — Pilih prodi tempat dosen mengajar dari dropdown menu.
>
> Setelah semua field terisi, klik tombol 'Simpan' untuk menambahkan dosen ke sistem."

---

### [4.6] SIMPAN & NOTIFIKASI SUKSES
> "Setelah mengklik Simpan, sistem akan memproses data Anda. Jika berhasil, Anda akan melihat notifikasi sukses dan dosen baru akan muncul di daftar. Jika ada error, sistem akan menampilkan pesan kesalahan — pastikan semua field terisi dengan benar."

---

### [4.7] MASTER DATA KELAS - OVERVIEW
> "Sekarang mari kita lihat Master Data Kelas. Klik submenu 'Data Kelas' untuk melihat daftar semua kelas yang terdaftar. Proses menambah kelas baru serupa dengan menambah dosen — klik 'Tambah Kelas' dan isi form dengan:
>
> • **Kode Kelas** — Identifier unik kelas. Contoh: IF-101
> • **Nama Kelas** — Nama lengkap kelas. Contoh: Kelas A Informatika 2023
> • **Jumlah Mahasiswa** — Berapa banyak mahasiswa di kelas ini
> • **Program Studi** — Prodi yang dimiliki kelas ini
>
> Jumlah mahasiswa penting karena sistem akan memastikan kapasitas ruangan cukup saat membuat jadwal."

---

### [4.8] MASTER DATA RUANGAN
> "Berikutnya adalah Master Data Ruangan. Di sini Anda bisa kelola daftar ruangan yang tersedia untuk penjadwalan. Field yang perlu diisi adalah:
>
> • **Kode Ruangan** — Identifier ruangan. Contoh: R-101
> • **Nama Ruangan** — Nama atau lokasi ruangan. Contoh: Ruang A Lantai 1
> • **Kapasitas** — Berapa banyak mahasiswa yang bisa duduk di ruangan ini
> • **Jenis Ruangan** — Tipe ruangan, misalnya Lab, Kelas, Auditorium, dll
>
> Informasi kapasitas sangat penting karena sistem akan otomatis mengecek apakah kapasitas ruangan cukup untuk menampung jumlah mahasiswa di kelas yang dijadwalkan."

---

### [4.9] MASTER DATA MATA KULIAH
> "Yang terakhir adalah Master Data Mata Kuliah. Di sini Anda mengelola semua mata kuliah yang ditawarkan. Field yang perlu diisi:
>
> • **Kode Mata Kuliah** — Identifier unik. Contoh: IF-101
> • **Nama Mata Kuliah** — Nama lengkap. Contoh: Pemrograman Dasar
> • **SKS** — Satuan Kredit Semester (1-6 SKS)
> • **Semester** — Semester berapa mata kuliah ini ditawarkan (1-8)
>
> Setelah semua master data lengkap dan benar, kita bisa lanjut ke proses penjadwalan. Mari kita coba fitur Generate Jadwal terlebih dahulu."

---

## BAGIAN 5: GENERATE JADWAL

### [5.1] PENJELASAN GENERATE JADWAL
> "Sekarang kita masuk ke fitur Generate Jadwal. Ini adalah fitur untuk membuat jadwal secara otomatis menggunakan algoritma Graph Coloring. Sistem akan secara cerdas membagi kelas ke slot waktu yang berbeda sehingga tidak ada bentrok antara:
>
> • Dosen — Satu dosen tidak bisa mengajar di dua tempat sekaligus
> • Ruangan — Satu ruangan tidak bisa dipakai untuk dua kelas sekaligus
> • Kelas — Satu kelas tidak bisa ada di dua tempat sekaligus
>
> Fitur ini sangat berguna jika Anda ingin membuat jadwal untuk banyak kelas sekaligus dalam hitungan detik. Mari kita coba."

---

### [5.2] KLIK MENU GENERATE JADWAL
> "Klik menu 'Generate Jadwal' di sidebar untuk membuka halaman generator."

---

### [5.3] HALAMAN GENERATE JADWAL - TAMPILAN FORM
> "Halaman Generate Jadwal menampilkan form dengan beberapa opsi:
>
> **1. Pilih Program Studi** — Anda bisa memilih satu prodi spesifik, atau biarkan kosong untuk generate semua prodi. Jika Anda hanya ingin membuat jadwal untuk prodi Informatika saja, pilih dari dropdown.
>
> **2. Preview** — Tombol ini untuk melihat hasil penjadwalan terlebih dahulu tanpa menyimpannya ke database (dry-run). Sangat berguna untuk pengecekan sebelum commit.
>
> **3. Replace Existing** — Jika Anda pernah generate sebelumnya dan ingin menggantikan jadwal lama, centang opsi ini. Jika tidak, biarkan kosong untuk menambah jadwal baru.
>
> **4. Apply (Commit)** — Tombol ini untuk menyimpan jadwal yang sudah di-preview ke database secara permanen."

---

### [5.4] MEMILIH PROGRAM STUDI (OPSIONAL)
> "Mari kita pilih satu program studi untuk di-generate. Klik dropdown dan pilih, misalnya, 'Informatika'. Atau jika Anda ingin generate jadwal untuk semua prodi sekaligus, cukup biarkan field ini kosong. Untuk contoh kali ini, saya akan memilih 'Informatika'."

---

### [5.5] KLIK PREVIEW
> "Sekarang klik tombol 'Preview' untuk melihat bagaimana sistem akan menjadwalkan kelas-kelas di prodi Informatika. Sistem akan menjalankan algoritma dan menampilkan hasil tanpa menyimpan ke database dulu."

---

### [5.6] HASIL PREVIEW
> "Hasil preview menunjukkan:
>
> • **Total Jadwal Berhasil** — Sistem berhasil membuat jadwal untuk X kelas
> • **Kelas yang Berhasil Dijadwalkan** — Daftar kelas dengan detail waktu, dosen, ruangan
> • **Kelas yang Di-skip** — Jika ada kelas yang tidak bisa dijadwalkan, akan ditampilkan di sini dengan alasan mengapa (misal karena tidak ada ruangan yang cukup kapasitasnya, atau konflik jadwal dosen)
>
> Jika Anda puas dengan hasil preview, kita bisa lanjut ke step berikutnya untuk menyimpan jadwal ini."

---

### [5.7] MEMERIKSA HASIL PREVIEW
> "Mari kita lihat detail hasil preview. Setiap baris menampilkan satu jadwal dengan informasi:
>
> • **Kelas** — Nama kelas yang dijadwalkan
> • **Mata Kuliah** — Mata kuliah apa yang diajarkan
> • **Dosen** — Siapa dosen pengampu
> • **Ruangan** — Di ruangan mana
> • **Hari & Waktu** — Jadwal kapan (Senin jam 08:00-10:00, misalnya)
>
> Jika hasil terlihat bagus dan tidak ada konflik, kita bisa lanjut menyimpannya. Jika ada masalah, kita bisa kembali ke Master Data untuk menyesuaikan data yang ada."

---

### [5.8] CENTANG REPLACE (OPSIONAL)
> "Sebelum menyimpan, ada opsi 'Replace existing generated schedules'. Opsi ini digunakan jika Anda sudah pernah generate jadwal sebelumnya dan ingin menggantikannya dengan yang baru. Untuk contoh ini, saya akan membiarkannya unchecked, artinya jadwal baru akan ditambahkan tanpa menghapus yang lama."

---

### [5.9] KLIK APPLY (COMMIT)
> "Sekarang klik tombol 'Apply (Commit)' untuk menyimpan jadwal yang sudah di-preview ke database. Sistem akan memproses dan menyimpan setiap jadwal."

---

### [5.10] NOTIFIKASI SUKSES APPLY
> "Selamat! Jadwal berhasil disimpan ke sistem. Notifikasi akan menampilkan berapa banyak jadwal yang berhasil disimpan. Sekarang jadwal sudah tersimpan dan bisa dilihat di halaman 'Lihat Jadwal'. Mari kita verifikasi dengan membuka halaman tersebut."

---

## BAGIAN 6: HYBRID SCHEDULING

### [6.1] PENJELASAN HYBRID SCHEDULING
> "Selain Generate Jadwal yang otomatis, sistem juga menyediakan fitur Hybrid Scheduling. Ini adalah fitur yang lebih interaktif dan fleksibel.
>
> Dengan Hybrid Scheduling, Anda bisa:
> 1. Lihat matriks ketersediaan slot waktu (hari dan jam)
> 2. Pilih slot waktu tertentu yang kosong (hijau = semua resource tersedia, kuning = beberapa tersedia)
> 3. Sistem akan otomatis merekomendasikan dosen, ruangan, dan kelas yang cocok untuk slot tersebut
> 4. Anda tinggal confirm untuk menyimpan jadwal
>
> Ini sangat berguna saat Anda ingin menargetkan slot khusus atau melakukan penjadwalan manual dengan bantuan otomatis."

---

### [6.2] KLIK MENU HYBRID SCHEDULE
> "Mari kita coba fitur Hybrid Schedule. Klik menu 'Hybrid Schedule' di sidebar."

---

### [6.3] HALAMAN HYBRID SCHEDULE - MATRIKS KETERSEDIAAN
> "Halaman Hybrid Schedule menampilkan matriks ketersediaan. Baris menunjukkan hari-hari dalam seminggu (Senin-Jumat), dan kolom menunjukkan slot waktu (08:00-10:00, 10:00-12:00, 13:00-15:00, 15:00-17:00, dll).
>
> Warna setiap sel menunjukkan ketersediaan resource:
> • **Hijau** — Semua resource (dosen, ruangan, kelas) tersedia di slot ini
> • **Kuning** — Beberapa resource tersedia, mungkin ada yang sudah ter-booking
> • **Merah** — Tidak ada resource yang tersedia; slot ini sudah penuh
>
> Anda hanya bisa memilih slot berwarna hijau atau kuning. Mari kita pilih satu slot."

---

### [6.4] PILIH PROGRAM STUDI (OPSIONAL)
> "Untuk mempersempit pilihan, kita bisa memilih program studi tertentu. Klik dropdown dan pilih 'Informatika'. Sistem akan mem-filter hanya resource (dosen, kelas, ruangan) yang relevan dengan prodi Informatika."

---

### [6.5] PILIH SLOT WAKTU
> "Sekarang mari kita pilih satu slot waktu untuk dijadwalkan. Saya akan memilih slot Senin jam 10:00-12:00 yang berwarna hijau. Klik pada sel tersebut."

---

### [6.6] PANEL PREVIEW MUNCUL
> "Setelah memilih slot, panel preview muncul di sebelah kanan layar. Panel ini menampilkan:
>
> • **Slot yang Dipilih** — Waktu yang Anda pilih (Senin, 10:00-12:00)
> • **Dropdown Kelas** — Daftar kelas yang bisa dijadwalkan di slot ini
> • **Dosen Direkomendasikan** — Sistem otomatis memilih dosen yang cocok berdasarkan ketersediaan
> • **Ruangan Direkomendasikan** — Sistem otomatis memilih ruangan dengan kapasitas yang cukup
>
> Anda bisa mengubah pilihan kelas jika ingin, dan sistem akan otomatis menyesuaikan rekomendasi dosen dan ruangan."

---

### [6.7] MEMILIH KELAS (OPSIONAL)
> "Di dropdown Kelas, Anda bisa memilih kelas mana yang ingin dijadwalkan di slot ini. Sistem sudah memfilter hanya kelas-kelas yang belum punya jadwal atau mata kuliah di slot ini. Pilih satu kelas, misalnya 'Kelas A Informatika 2023'."

---

### [6.8] VERIFIKASI REKOMENDASI
> "Setelah memilih kelas, sistem otomatis merekomendasikan:
>
> • **Dosen** — Dr. Budi Santoso (dari Master Data, sudah diverifikasi tidak bentrok)
> • **Ruangan** — Ruang A Lantai 1, Kapasitas 40 (cukup untuk 35 mahasiswa di kelas ini)
> • **Mata Kuliah** — Pemrograman Dasar (sesuai kelas dan dosen)
>
> Jika semua informasi sudah benar dan Anda setuju, klik tombol 'Confirm & Save'."

---

### [6.9] KLIK CONFIRM & SAVE
> "Sekarang klik tombol 'Confirm & Save' untuk menyimpan jadwal ini ke database. Sistem akan melakukan validasi akhir sebelum menyimpan."

---

### [6.10] NOTIFIKASI SUKSES & PEMBARUAN MATRIKS
> "Selamat! Jadwal berhasil disimpan. Matriks akan otomatis ter-update — slot yang tadinya hijau sekarang berubah menjadi warna yang berbeda karena resource sudah terpakai. Anda bisa terus memilih slot lain untuk menambah jadwal, atau berhenti di sini."

---

## BAGIAN 7: LIHAT JADWAL, EDIT, RESET

### [7.1] PENJELASAN LIHAT JADWAL
> "Sekarang mari kita lihat jadwal yang sudah kita buat dari fitur Generate dan Hybrid Schedule. Fitur 'Lihat Jadwal' menampilkan semua jadwal Anda dengan opsi untuk melihat detail, mengedit, atau menghapus. Mari kita buka halaman tersebut."

---

### [7.2] KLIK MENU LIHAT JADWAL
> "Klik menu 'Lihat Jadwal' di sidebar untuk membuka halaman daftar jadwal."

---

### [7.3] HALAMAN LIHAT JADWAL - TAMPILAN LIST
> "Halaman Lihat Jadwal menampilkan daftar lengkap semua jadwal yang sudah dibuat — baik dari Generate Jadwal maupun Hybrid Schedule. Setiap baris menampilkan:
>
> • **Kelas** — Nama kelas
> • **Mata Kuliah** — Mata kuliah yang diajarkan
> • **Dosen** — Dosen pengampu
> • **Ruangan** — Lokasi kelas
> • **Hari & Waktu** — Jadwal hari dan jam
> • **Aksi** — Tombol Edit, Hapus, atau Detail
>
> Anda juga bisa memfilter jadwal berdasarkan Program Studi, Hari, atau kriteria lainnya menggunakan dropdown di atas."

---

### [7.4] MENCARI JADWAL SPESIFIK
> "Jika ingin mencari jadwal spesifik, gunakan dropdown filter. Misalnya, saya ingin melihat hanya jadwal Informatika pada hari Senin. Klik dropdown Program Studi, pilih 'Informatika', lalu klik dropdown Hari, pilih 'Senin'. Tabel akan otomatis ter-update menampilkan hanya jadwal yang sesuai filter."

---

### [7.5] MELIHAT DETAIL JADWAL
> "Untuk melihat detail lengkap satu jadwal, klik tombol 'Detail'. Modal atau panel akan menampilkan semua informasi jadwal tersebut, termasuk kapasitas ruangan vs jumlah mahasiswa di kelas (untuk verifikasi bahwa ruangan cukup besar)."

---

### [7.6] MENGEDIT JADWAL
> "Jika Anda ingin mengubah jadwal (misal: mengganti dosen, ruangan, atau waktu), klik tombol 'Edit'. Form akan terbuka dan Anda bisa mengubah data yang ada. Pastikan perubahan tidak menimbulkan bentrok — sistem akan memberitahu jika ada masalah. Setelah selesai, klik 'Simpan'."

---

### [7.7] MENGHAPUS JADWAL MANUAL
> "Untuk menghapus satu jadwal, klik tombol 'Hapus'. Sistem akan meminta konfirmasi sebelum menghapus, untuk mencegah penghapusan yang tidak sengaja."

---

### [7.8] FITUR RESET & UNDO
> "Di halaman Lihat Jadwal, ada fitur penting untuk reset dan undo:
>
> • **Reset Run** — Jika Anda ingin menghapus semua jadwal yang dihasilkan dari satu kali Generate (satu run), gunakan opsi ini. Sistem akan menampilkan daftar run yang tersedia.
>
> • **Reset Semua** — Menghapus semua jadwal Anda (gunakan dengan hati-hati!).
>
> • **Undo** — Jika Anda baru saja melakukan reset dan ingin membatalkannya, fitur Undo akan restore jadwal yang terhapus (selama soft-delete masih aktif di sistem)."

---

### [7.9] MENJALANKAN RESET RUN
> "Untuk menghapus jadwal dari satu run tertentu (misal: generate yang Anda jalankan tadi), klik 'Reset Run'. Sistem akan menampilkan daftar semua run yang Anda jalankan. Pilih run yang ingin dihapus, lalu klik tombol reset. Jadwal dari run tersebut akan dihapus."

---

### [7.10] MENGGUNAKAN UNDO
> "Jika Anda menyesal setelah menghapus jadwal, Anda bisa menggunakan fitur Undo untuk mengembalikannya. Klik opsi 'Undo' dan jadwal yang terhapus akan di-restore (dengan syarat soft-delete masih aktif dan tidak terlalu lama sejak penghapusan)."

---

### [7.11] TAMBAH JADWAL MANUAL
> "Anda juga bisa menambah jadwal manual tanpa menggunakan fitur Generate atau Hybrid Schedule. Klik tombol 'Tambah Jadwal', lalu isi form dengan:
>
> • **Kelas** — Pilih kelas yang ingin dijadwalkan
> • **Mata Kuliah** — Pilih mata kuliah
> • **Dosen** — Pilih dosen pengampu
> • **Ruangan** — Pilih ruangan
> • **Hari & Waktu** — Pilih hari dan jam pelajaran
>
> Sistem akan melakukan validasi otomatis:
> - Cek kapasitas ruangan (apakah cukup untuk jumlah mahasiswa di kelas)
> - Cek konflik dosen (apakah dosen tidak bentrok di waktu yang sama)
> - Cek konflik ruangan (apakah ruangan tidak digunakan untuk kelas lain di waktu yang sama)
>
> Jika semua validasi berhasil, jadwal akan tersimpan. Jika ada masalah, sistem akan menampilkan pesan error yang jelas."

---

## BAGIAN 8: PENUTUP & TIPS

### [8.1] RINGKASAN FITUR UTAMA
> "Sekarang kita sudah melalui semua fitur utama sistem AutoScheduler:
>
> **1. Master Data** — Persiapkan data dosen, kelas, ruangan, dan mata kuliah
> **2. Generate Jadwal** — Buat jadwal otomatis untuk banyak kelas sekaligus
> **3. Hybrid Schedule** — Pilih slot waktu tertentu dan biarkan sistem mengalokasikan resource
> **4. Lihat Jadwal** — Lihat, edit, hapus, dan manage semua jadwal
> **5. Reset & Undo** — Kelola riwayat jadwal dan kembalikan yang terhapus jika perlu
>
> Dengan fitur-fitur ini, Anda bisa membuat penjadwalan kuliah yang kompleks dengan mudah dan cepat, tanpa bentrok, dan tanpa ribet."

---

### [8.2] TIPS & BEST PRACTICES
> "Beberapa tips untuk hasil penjadwalan yang optimal:
>
> **Tips 1: Persiapkan Master Data dengan Baik**
> Sebelum generate, pastikan data dosen, kelas, ruangan, dan mata kuliah sudah lengkap dan benar. Data yang tidak lengkap akan menyebabkan banyak kelas yang tidak bisa dijadwalkan (di-skip).
>
> **Tips 2: Selalu Gunakan Preview Terlebih Dahulu**
> Sebelum menyimpan hasil generate, selalu klik 'Preview' dulu untuk melihat hasilnya. Ini membantu Anda mendeteksi masalah sebelum data tersimpan ke database.
>
> **Tips 3: Gunakan Replace dengan Hati-hati**
> Jika centang 'Replace existing generated schedules', jadwal lama akan dihapus. Pastikan Anda benar-benar ingin menggantikan jadwal yang ada.
>
> **Tips 4: Hybrid Schedule untuk Slot Khusus**
> Gunakan Hybrid Schedule ketika Anda ingin menargetkan slot waktu tertentu atau melakukan fine-tuning pada hasil generate.
>
> **Tips 5: Backup Data Penting**
> Sebelum melakukan operasi besar (misal reset semua), pertimbangkan untuk backup data atau catat hasilnya terlebih dahulu.
>
> **Tips 6: Gunakan Filter untuk Navigasi Cepat**
> Di halaman Lihat Jadwal, gunakan filter untuk mencari jadwal spesifik dengan cepat."

---

### [8.3] TROUBLESHOOTING CEPAT
> "Jika Anda mengalami masalah, berikut beberapa solusi cepat:
>
> **Masalah 1: 'Tidak ada ruangan tersisa untuk slot ini'**
> Artinya, semua ruangan sudah penuh di slot itu. Solusi:
> - Cek kapasitas ruangan — apakah ruangan cukup besar?
> - Tambahkan ruangan baru dari Master Data
> - Atau pilih slot waktu alternatif
>
> **Masalah 2: 'Dosen bentrok'**
> Dosen sudah punya jadwal di slot yang sama. Solusi:
> - Pilih kelas lain atau slot alternatif
> - Atau ganti dosen dengan yang lain
>
> **Masalah 3: 'Kelas sudah punya mata kuliah di slot ini'**
> Kelas sudah dijadwalkan untuk mata kuliah lain di waktu yang sama. Solusi:
> - Pilih slot waktu yang berbeda
> - Atau pilih kelas yang lain
>
> **Masalah 4: Login gagal atau lupa password**
> Hubungi administrator untuk reset akun atau reset password."

---

### [8.4] SUMBER BANTUAN & SUPPORT
> "Jika Anda butuh bantuan lebih lanjut:
>
> **1. Help Desk Widget** — Klik ikon Help Desk di sudut kanan bawah halaman untuk menghubungi tim support.
>
> **2. Pusat Bantuan** — Klik link 'Pusat Bantuan' di footer untuk melihat FAQ dan panduan lebih detail.
>
> **3. Email Support** — Kirim email ke support@university.ac.id jika masalah Anda tidak bisa diatasi melalui help desk.
>
> **4. Video Tutorial** — Tonton video tutorial lainnya di channel resmi kami untuk mempelajari fitur-fitur lebih lanjut.
>
> **5. Administrator** — Hubungi administrator sistem jika ada masalah teknis yang serius atau butuh reset data."

---

### [8.5] CLOSING
> "Terima kasih telah menonton tutorial AutoScheduler. Semoga panduan ini membantu Anda dalam menggunakan sistem penjadwalan kuliah yang cerdas dan efisien. Dengan AutoScheduler, Anda bisa menghemat waktu dan mengurangi kesalahan dalam pembuatan jadwal kuliah.
>
> Jika ada pertanyaan, saran, atau feedback, jangan ragu untuk menghubungi tim support kami. Selamat menggunakan AutoScheduler, dan semoga penjadwalan kuliah Anda lancar tanpa bentrok!
>
> Sampai jumpa di video tutorial berikutnya. Bye bye!"

---

## INDEX DIALOG LENGKAP

| ID | Bagian | Scene | Durasi |
|---|---|---|---|
| [1.1] | Pembukaan | Intro | 15 detik |
| [1.2] | Pembukaan | Membuka Browser | 15 detik |
| [2.1] | Login | Halaman Login | 20 detik |
| [2.2] | Login | Mengisi Email | 20 detik |
| [2.3] | Login | Mengisi Password | 15 detik |
| [2.4] | Login | Klik Login | 15 detik |
| [2.5] | Login | Sukses Login | 20 detik |
| [3.1] | Dashboard | Menu Sidebar | 45 detik |
| [3.2] | Dashboard | Statistik | 20 detik |
| [3.3] | Dashboard | Help & Footer | 15 detik |
| [4.1] | Master Data | Pentingnya Master Data | 30 detik |
| [4.2] | Master Data | Menu Master Data | 15 detik |
| [4.3] | Master Data | Daftar Dosen | 30 detik |
| [4.4] | Master Data | Tambah Dosen | 15 detik |
| [4.5] | Master Data | Form Dosen | 35 detik |
| [4.6] | Master Data | Simpan Dosen | 20 detik |
| [4.7] | Master Data | Master Data Kelas | 35 detik |
| [4.8] | Master Data | Master Data Ruangan | 35 detik |
| [4.9] | Master Data | Master Data Mata Kuliah | 40 detik |
| [5.1] | Generate | Penjelasan Generate | 40 detik |
| [5.2] | Generate | Menu Generate | 10 detik |
| [5.3] | Generate | Form Generate | 45 detik |
| [5.4] | Generate | Pilih Prodi | 20 detik |
| [5.5] | Generate | Klik Preview | 15 detik |
| [5.6] | Generate | Hasil Preview | 35 detik |
| [5.7] | Generate | Periksa Preview | 40 detik |
| [5.8] | Generate | Replace Option | 25 detik |
| [5.9] | Generate | Klik Apply | 15 detik |
| [5.10] | Generate | Notifikasi Sukses | 20 detik |
| [6.1] | Hybrid | Penjelasan Hybrid | 40 detik |
| [6.2] | Hybrid | Menu Hybrid | 10 detik |
| [6.3] | Hybrid | Matriks Ketersediaan | 45 detik |
| [6.4] | Hybrid | Pilih Prodi | 20 detik |
| [6.5] | Hybrid | Pilih Slot | 15 detik |
| [6.6] | Hybrid | Panel Preview | 45 detik |
| [6.7] | Hybrid | Pilih Kelas | 25 detik |
| [6.8] | Hybrid | Verifikasi | 30 detik |
| [6.9] | Hybrid | Confirm & Save | 15 detik |
| [6.10] | Hybrid | Update Matriks | 20 detik |
| [7.1] | Lihat Jadwal | Penjelasan | 15 detik |
| [7.2] | Lihat Jadwal | Menu | 10 detik |
| [7.3] | Lihat Jadwal | Tampilan List | 40 detik |
| [7.4] | Lihat Jadwal | Filter | 30 detik |
| [7.5] | Lihat Jadwal | Detail | 20 detik |
| [7.6] | Lihat Jadwal | Edit | 25 detik |
| [7.7] | Lihat Jadwal | Hapus | 20 detik |
| [7.8] | Lihat Jadwal | Reset & Undo | 40 detik |
| [7.9] | Lihat Jadwal | Reset Run | 25 detik |
| [7.10] | Lihat Jadwal | Undo | 20 detik |
| [7.11] | Lihat Jadwal | Tambah Manual | 50 detik |
| [8.1] | Penutup | Ringkasan | 40 detik |
| [8.2] | Penutup | Tips | 60 detik |
| [8.3] | Penutup | Troubleshooting | 50 detik |
| [8.4] | Penutup | Support | 40 detik |
| [8.5] | Penutup | Closing | 30 detik |

---

**Total Durasi Video: 14-20 menit**

Dibuat: Desember 2025  
Versi: 1.0
