# PPDB Online SMK Coding

**Nama:** Mushallina Dzikri Rozana
**NRP:** 5025251218
**Kelas:** PWEB (B)

Latihan Penggunaan dan Pemilihan Database untuk Back End.

---

## 1. Deskripsi Proyek

PPDB Online SMK Coding (Penerimaan Peserta Didik Baru Online) adalah website untuk memudahkan penerimaan siswa baru secara daring. Website ini memiliki halaman beranda dan informasi pendaftaran, formulir pendaftaran calon siswa, serta halaman daftar nama pendaftar. Tersedia juga halaman admin (dengan login) untuk melihat, menambah, mengubah, dan menghapus data pendaftar.

Front end dibuat dengan HTML dan CSS, back end dengan PHP, dan data disimpan di MySQL.

## 2. Tujuan Proyek

- Memudahkan calon siswa mendaftar secara online.
- Menyediakan informasi pendaftaran di satu tempat.
- Memudahkan admin mengelola data calon siswa.
- Mengurangi pencatatan data pendaftar secara manual.
- Menerapkan pengelolaan data terstruktur menggunakan database.

## 3. Fitur Website

### Front End

| Fitur | Keterangan |
|---|---|
| Beranda | Pengenalan SMK Coding dan alur pendaftaran singkat |
| Informasi | Penjelasan tahapan pendaftaran |
| Formulir Pendaftaran | Input nama, alamat, jenis kelamin, agama, dan sekolah asal |
| Data Pendaftar | Daftar nama dan tanggal daftar (data pribadi lain tidak ditampilkan) |
| Login Admin | Pintu masuk admin ke dashboard |

### Back End

| Fitur | Keterangan |
|---|---|
| Autentikasi Admin | Verifikasi email dan password |
| Dashboard Admin | Total pendaftar dan jumlah pendaftar hari ini |
| Pengelolaan Data | Admin melihat seluruh data calon siswa |
| Tambah Data | Menyimpan data calon siswa baru |
| Edit Data | Memperbarui data calon siswa |
| Hapus Data | Menghapus data calon siswa |
| Logout | Mengakhiri sesi admin |

## 4. Ruang Lingkup Proyek

### 4.1 Pengelolaan Data

Database: `ppdb_smk_coding`, terdiri dari dua tabel.

**Tabel `users`**

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | INT, PRIMARY KEY, AUTO_INCREMENT | ID pengguna |
| nama | VARCHAR(64) | Nama pengguna |
| email | VARCHAR(100), UNIQUE | Email untuk login |
| password | VARCHAR(255) | Password (hash) |
| role | VARCHAR(16) | Peran pengguna (`admin`) |

**Tabel `calon_siswa`**

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | INT, PRIMARY KEY, AUTO_INCREMENT | ID calon siswa |
| nama | VARCHAR(64) | Nama calon siswa |
| alamat | VARCHAR(255) | Alamat |
| jenis_kelamin | VARCHAR(16) | Jenis kelamin |
| agama | VARCHAR(16) | Agama |
| sekolah_asal | VARCHAR(64) | Asal sekolah |
| tanggal_daftar | TIMESTAMP | Waktu pendaftaran (otomatis) |

Admin dapat melihat, menambah, mengubah, dan menghapus data. Pengunjung hanya dapat melihat nama pendaftar.

### 4.2 Logika Bisnis

1. Calon siswa mengisi formulir pendaftaran.
2. Data dikirim dengan metode POST ke `proses-pendaftaran.php`.
3. Data divalidasi, lalu disimpan ke MySQL.
4. Sistem menampilkan notifikasi berhasil atau gagal.
5. Admin login untuk masuk ke dashboard.
6. Admin mengelola data (tambah, edit, hapus).

### 4.3 Autentikasi dan Keamanan

- Login menggunakan email dan password.
- Password disimpan dengan `password_hash()` dan diverifikasi dengan `password_verify()`.
- Session PHP menjaga status login (`session_regenerate_id()` dipanggil saat login).
- Role dicek agar dashboard hanya dapat dibuka oleh admin.
- Prepared statement digunakan pada query database untuk mengurangi risiko SQL Injection.
- `htmlspecialchars()` digunakan saat menampilkan data untuk mencegah XSS.
- Penghapusan data memakai metode POST dan hanya bisa dilakukan admin.
- Logout menghapus session.

### 4.4 API

Pada tahap ini belum ada integrasi API eksternal. Pengembangan selanjutnya dapat mempertimbangkan payment gateway (jika ada biaya pendaftaran) atau WhatsApp API untuk notifikasi pendaftaran.

## 5. Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Front End | HTML, CSS |
| Back End | PHP |
| Database | MySQL |
| Web Server | Apache (XAMPP) |
| Code Editor | Visual Studio Code |
| Database Management | phpMyAdmin |

## 6. Struktur File

```
pendaftaran-siswa-2/
├── admin/
│   ├── admin.css              # Gaya halaman dashboard admin
│   └── index.php              # Dashboard admin (statistik + tabel data)
├── assets/
│   └── style.css              # Gaya halaman publik
├── buat-admin.php             # Membuat akun admin pertama (sekali pakai)
├── config.php                 # Koneksi database dan fungsi bantu
├── form-daftar.php            # Formulir pendaftaran
├── form-edit.php              # Formulir edit data (admin)
├── hapus.php                  # Proses hapus data (admin)
├── index.php                  # Beranda dan informasi
├── list-siswa.php             # Daftar nama pendaftar (publik)
├── login.php                  # Login admin
├── logout.php                 # Logout
├── ppdb_smk_coding.sql        # Struktur database
├── proses-edit.php            # Proses update data (admin)
└── proses-pendaftaran.php     # Proses simpan pendaftaran
```

## 7. Rencana Implementasi

| Tahap | Kegiatan |
|---|---|
| 1. Analisis Kebutuhan | Menentukan kebutuhan calon siswa dan admin serta fitur website |
| 2. Perancangan Sistem | Merancang halaman, alur sistem, dan database |
| 3. Pengembangan Front End | Membuat beranda, formulir, data pendaftar, dan login |
| 4. Pengembangan Back End | Membuat proses pendaftaran, autentikasi, dan pengelolaan data dengan PHP |
| 5. Integrasi Database | Menghubungkan website dengan MySQL |
| 6. Pengujian Sistem | Menguji pendaftaran, login, dashboard, edit, hapus, dan logout |
| 7. Evaluasi dan Penyempurnaan | Memperbaiki kesalahan dan memastikan fitur berjalan |

## 8. Cara Menjalankan

1. Salin folder project ke `htdocs/` XAMPP.
2. Jalankan **Apache** dan **MySQL** di XAMPP.
3. Buka phpMyAdmin, lalu import `ppdb_smk_coding.sql`.
4. Sesuaikan `config.php` jika MySQL memakai password.
5. Buka `http://localhost/pendaftaran-siswa-2/buat-admin.php` untuk membuat akun admin pertama.
6. Buka `http://localhost/pendaftaran-siswa-2/` untuk menggunakan website, dan `login.php` untuk masuk sebagai admin.

## 9. Tampilan Aplikasi

| Halaman | Screenshot |
|---|---|
| Beranda | ![Beranda](screenshots/beranda.png) |
| Formulir Pendaftaran | ![Formulir](screenshots/formulir.png) |
| Data Pendaftar | ![Data Pendaftar](screenshots/pendaftar.png) |
| Login Admin | ![Login](screenshots/login.png) |
| Dashboard Admin | ![Dashboard](screenshots/dashboard.png) |
| Edit Data | ![Edit](screenshots/edit.png) |

## 10. Hasil yang Diharapkan

Website PPDB Online SMK Coding yang dapat dipakai calon siswa untuk mendaftar secara daring dan membantu admin mengelola data pendaftar dengan lebih terstruktur dan efisien.

---

**Link localhost:** http://localhost/pendaftaran-siswa-2/
