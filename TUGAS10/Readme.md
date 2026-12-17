Nama: Mushallina Dzikri Rozana NRP: 5025251218 Kelas: PWEB (B)

SPESIFIKASI PROYEK WEBSITE PPDB Online SMK Coding
Nama Proyek

PPDB Online SMK Coding (Penerimaan Peserta Didik Baru Online)

Deskripsi Proyek

PPDB Online SMK Coding adalah website yang dibuat untuk memudahkan penerimaan siswa baru secara daring. Website ini punya halaman beranda dan informasi pendaftaran, formulir pendaftaran calon siswa, serta halaman daftar nama pendaftar. Ada juga halaman admin (dengan login) untuk melihat, menambah, mengubah, dan menghapus data pendaftar. Front end dibuat dengan HTML dan CSS, back end dengan PHP, dan data disimpan di MySQL.

Tujuan Proyek
Memudahkan calon siswa mendaftar secara online.
Menyediakan informasi pendaftaran di satu tempat.
Memudahkan admin mengelola data calon siswa.
Mengurangi pencatatan data pendaftar secara manual.
Menerapkan pengelolaan data terstruktur dengan database.
Fitur Website
Front End
Beranda: pengenalan SMK Coding dan alur pendaftaran singkat.
Informasi: penjelasan tahapan pendaftaran.
Formulir Pendaftaran: nama, alamat, jenis kelamin, agama, dan sekolah asal.
Data Pendaftar: daftar nama dan tanggal daftar (data pribadi lain tidak ditampilkan).
Login Admin: pintu masuk admin ke dashboard.
Back End
Autentikasi Admin: verifikasi email dan password.
Dashboard Admin: total pendaftar dan jumlah pendaftar hari ini.
Pengelolaan Data: admin melihat seluruh data calon siswa.
Tambah, Edit, dan Hapus Data.
Logout: mengakhiri sesi admin.
Ruang Lingkup Proyek
Pengelolaan Data

Database: ppdb_smk_coding, berisi dua tabel:

users: id, nama, email, password (hash), role.
calon_siswa: id, nama, alamat, jenis_kelamin, agama, sekolah_asal, tanggal_daftar.

Admin dapat melihat, menambah, mengubah, dan menghapus data. Pengunjung hanya bisa melihat nama pendaftar.

Logika Bisnis
Calon siswa mengisi formulir pendaftaran.
Data dikirim dengan metode POST ke proses-pendaftaran.php.
Data divalidasi lalu disimpan ke MySQL.
Sistem menampilkan notifikasi berhasil atau gagal.
Admin login untuk masuk ke dashboard.
Admin mengelola data (tambah, edit, hapus).
Autentikasi dan Keamanan
Login memakai email dan password.
Password disimpan dengan password_hash() dan dicek dengan password_verify().
Session PHP menjaga status login (session_regenerate_id() saat login).
Role dicek agar dashboard hanya bisa dibuka admin.
Prepared statement pada query database untuk mengurangi risiko SQL Injection.
htmlspecialchars() saat menampilkan data untuk mencegah XSS.
Penghapusan data memakai metode POST dan hanya bisa dilakukan admin.
Logout menghapus session.
API

Pada tahap ini belum ada integrasi API eksternal. Pengembangan selanjutnya bisa mempertimbangkan payment gateway (jika ada biaya pendaftaran) atau WhatsApp API untuk notifikasi.

Rencana Implementasi
Tahap	Kegiatan
1. Analisis Kebutuhan	Menentukan kebutuhan calon siswa dan admin serta fitur website
2. Perancangan Sistem	Merancang halaman, alur sistem, dan database
3. Pengembangan Front End	Membuat beranda, formulir, data pendaftar, dan login
4. Pengembangan Back End	Membuat proses pendaftaran, autentikasi, dan pengelolaan data dengan PHP
5. Integrasi Database	Menghubungkan website dengan MySQL
6. Pengujian Sistem	Menguji pendaftaran, login, dashboard, edit, hapus, dan logout
7. Evaluasi	Memperbaiki kesalahan dan memastikan fitur berjalan
Teknologi yang Digunakan
Komponen	Teknologi
Front End	HTML, CSS
Back End	PHP
Database	MySQL
Web Server	Apache (XAMPP)
Code Editor	Visual Studio Code
Database Management	phpMyAdmin
Struktur File
pendaftaran-siswa-2/
├── admin/
│   ├── admin.css
│   └── index.php
├── assets/
│   └── style.css
├── buat-admin.php
├── config.php
├── form-daftar.php
├── form-edit.php
├── hapus.php
├── index.php
├── list-siswa.php
├── login.php
├── logout.php
├── ppdb_smk_coding.sql
├── proses-edit.php
└── proses-pendaftaran.php
Hasil yang Diharapkan

Website PPDB Online SMK Coding yang dapat dipakai calon siswa untuk mendaftar secara daring dan membantu admin mengelola data pendaftar dengan lebih terstruktur dan efisien.
