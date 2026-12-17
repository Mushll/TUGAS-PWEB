# PPDB Online SMK Coding

**Nama:** Mushallina Dzikri Rozana
**NRP:** 5025251218
**Kelas:** PWEB (B)

Latihan CRUD 2: Pendaftaran Siswa Baru (PHP dan MySQL).

---

## 1. Deskripsi Proyek

PPDB Online SMK Coding adalah aplikasi web Penerimaan Peserta Didik Baru yang dibuat untuk membantu proses pendaftaran siswa secara digital. Aplikasi memakai **PHP** sebagai bahasa pemrograman backend dan **MySQL** sebagai basis data. Aplikasi memiliki dua jenis pengguna:

- **Siswa:** membuat akun, login, mengisi biodata, memilih program keahlian, mengirim pendaftaran, dan memantau status seleksi.
- **Admin:** melihat data pendaftar, mengedit biodata, mengubah status pendaftaran, dan menghapus data pendaftaran.

## 2. Fitur Aplikasi

### A. Halaman Publik

- Beranda berisi informasi PPDB, ringkasan program keahlian, dan alur pendaftaran.
- Halaman program keahlian (data diambil dari database).
- Halaman kontak dan lokasi sekolah dengan Google Maps.
- Halaman data pendaftar (hanya nama, jurusan, dan tanggal daftar).

### B. Fitur Siswa

- Registrasi akun, login, dan logout.
- Pengisian biodata dan pemilihan program keahlian.
- Pengiriman formulir pendaftaran (satu akun hanya bisa mendaftar satu kali).
- Dashboard siswa: biodata, nomor pendaftaran, dan status seleksi (**Menunggu**, **Diterima**, **Ditolak**).
- Catatan dari panitia dan riwayat perubahan status.

### C. Fitur Admin

- Login admin dan dashboard admin.
- Statistik jumlah pendaftar (total, per status, dan per jurusan).
- Filter data pendaftar berdasarkan status.
- Mengedit biodata siswa dan pilihan jurusan.
- Mengubah status pendaftaran dengan catatan otomatis sesuai status (catatan dapat diedit).
- Menyimpan riwayat setiap perubahan status.
- Menghapus data pendaftaran.

## 3. Teknologi yang Digunakan

| Teknologi | Fungsi |
|---|---|
| HTML | Membuat struktur halaman web |
| CSS | Mengatur tampilan dan desain aplikasi |
| JavaScript | Konfirmasi hapus, validasi konfirmasi password, tampil/sembunyi password, dan catatan otomatis pada ubah status |
| PHP | Mengelola proses backend aplikasi |
| MySQL | Menyimpan data aplikasi |
| phpMyAdmin | Mengelola database |
| Apache | Menjalankan web server |
| XAMPP | Menyediakan lingkungan pengembangan lokal |
| Visual Studio Code | Editor kode program |

## 4. Struktur Database

Database bernama `ppdb_smk_coding2` dan terdiri dari lima tabel.

| No. | Nama Tabel | Fungsi |
|---|---|---|
| 1 | `users` | Menyimpan akun pengguna (nama, email, password hash, dan role `admin`/`siswa`) |
| 2 | `siswa` | Menyimpan biodata calon siswa |
| 3 | `jurusan` | Menyimpan informasi program keahlian |
| 4 | `pendaftaran` | Menyimpan data pendaftaran, jurusan pilihan, status seleksi, dan catatan |
| 5 | `riwayat_status` | Menyimpan riwayat perubahan status pendaftaran |

### Relasi Antar Tabel

- `users` terhubung dengan `siswa` melalui `id_user`.
- `siswa` terhubung dengan `pendaftaran` melalui `id_siswa`.
- `jurusan` terhubung dengan `pendaftaran` melalui `id_jurusan`.
- `pendaftaran` terhubung dengan `riwayat_status` melalui `id_pendaftaran`.
- `users` (sebagai admin) terhubung dengan `riwayat_status` melalui `id_admin`.

```mermaid
erDiagram
    users ||--o| siswa : "memiliki biodata"
    siswa ||--o| pendaftaran : "melakukan"
    jurusan ||--o{ pendaftaran : "dipilih pada"
    pendaftaran ||--o{ riwayat_status : "memiliki"
    users ||--o{ riwayat_status : "diubah oleh admin"

    users {
        int id PK
        varchar nama
        varchar email UK
        varchar password
        enum role
    }
    siswa {
        int id PK
        int id_user FK
        varchar nama_lengkap
        varchar no_hp
        varchar alamat
        enum jenis_kelamin
        varchar agama
        varchar sekolah_asal
    }
    jurusan {
        int id PK
        varchar kode UK
        varchar nama
        text deskripsi
    }
    pendaftaran {
        int id PK
        int id_siswa FK
        int id_jurusan FK
        enum status
        varchar catatan
        timestamp tanggal_daftar
    }
    riwayat_status {
        int id PK
        int id_pendaftaran FK
        int id_admin FK
        enum status_lama
        enum status_baru
        varchar catatan
        timestamp waktu
    }
```

Relasi memakai `ON DELETE CASCADE`: menghapus data `siswa` otomatis menghapus `pendaftaran` dan `riwayat_status` miliknya. Akun login di tabel `users` tetap ada sehingga siswa dapat mendaftar ulang.

## 5. Program Keahlian

| Kode | Program Keahlian |
|---|---|
| IF | Informatika |
| RPL | Rekayasa Perangkat Lunak |
| RKA | Rekayasa Kecerdasan Artifisial |

Data program keahlian dimasukkan otomatis saat file SQL di-import, dan dipakai pada halaman publik serta pilihan jurusan di formulir pendaftaran.

## 6. Alur Penggunaan Aplikasi

### Alur Siswa

1. Pengunjung membuka beranda dan melihat informasi sekolah serta program keahlian.
2. Calon siswa membuat akun melalui halaman registrasi, lalu login.
3. Siswa mengisi biodata dan memilih program keahlian.
4. Siswa mengirim formulir. Data tersimpan dengan status awal **Menunggu**.
5. Siswa memantau status dan catatan panitia melalui dashboard.

### Alur Admin

1. Admin login dan masuk ke dashboard.
2. Admin melihat statistik dan daftar pendaftar (dapat difilter berdasarkan status).
3. Admin mengedit biodata atau pilihan jurusan bila diperlukan.
4. Admin memverifikasi dan mengubah status pendaftaran.
5. Sistem menyimpan perubahan beserta riwayatnya, lalu siswa melihat hasilnya di dashboard.

## 7. Struktur Folder Proyek

```
ppdb_smk_coding2/
├── admin/
│   ├── index.php              # Dashboard admin
│   ├── admin.css              # Gaya halaman admin
│   ├── edit-siswa.php         # Form edit biodata & jurusan
│   ├── update-siswa.php       # Proses update biodata
│   ├── ubah-status.php        # Form + proses ubah status & riwayat
│   └── hapus-pendaftaran.php  # Proses hapus pendaftaran
├── siswa/
│   └── index.php              # Dashboard siswa
├── assets/
│   ├── css/style.css          # Gaya halaman publik
│   └── js/app.js              # Interaksi (konfirmasi, validasi, catatan otomatis)
├── screenshots/               # Tangkapan layar untuk README
├── buat-admin.php             # Membuat akun admin pertama (sekali pakai)
├── config.php                 # Koneksi database & fungsi bantu
├── index.php                  # Beranda
├── jurusan.php                # Program keahlian
├── kontak.php                 # Kontak & lokasi
├── list-siswa.php             # Data pendaftar (publik)
├── registrasi.php             # Registrasi akun siswa
├── login.php                  # Login siswa & admin
├── logout.php                 # Logout
├── pendaftaran.php            # Formulir pendaftaran
└── ppdb_smk_coding2.sql       # Struktur database + data jurusan
```

## 8. Cara Menjalankan Aplikasi

### Persiapan

Pastikan perangkat sudah memiliki XAMPP, Visual Studio Code, dan browser.

### Langkah Instalasi

1. Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel.
2. Salin folder project ke `C:\xampp\htdocs\` dan pastikan nama foldernya `ppdb_smk_coding2`.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`), lalu **Import** file `ppdb_smk_coding2.sql`. Database, lima tabel, dan data program keahlian akan terbentuk otomatis.
4. Sesuaikan koneksi database pada `config.php` bila perlu:

   ```php
   $server = "localhost";
   $user = "root";
   $password = "";
   $nama_database = "ppdb_smk_coding2";
   ```

5. Buka `http://localhost/ppdb_smk_coding2/buat-admin.php` untuk membuat akun admin pertama. Halaman ini otomatis terkunci setelah admin ada.
6. Buka aplikasi di `http://localhost/ppdb_smk_coding2/`.

## 9. Keamanan dan Validasi

- Password disimpan dengan `password_hash()` dan diverifikasi dengan `password_verify()`.
- Session dipakai untuk autentikasi, dan `session_regenerate_id()` dipanggil saat login.
- Akses halaman dibatasi berdasarkan role: halaman admin hanya untuk admin, halaman siswa hanya untuk siswa.
- Seluruh query memakai prepared statement untuk mencegah SQL Injection.
- `htmlspecialchars()` dipakai pada semua output untuk mencegah XSS.
- Validasi data registrasi dan biodata dilakukan di sisi server (format email, panjang password, nomor HP, pilihan agama, jenis kelamin, dan jurusan).
- Transaksi database dipakai saat mengirim pendaftaran, memperbarui biodata, mengubah status beserta riwayatnya, dan menghapus data.
- Penghapusan data hanya lewat metode POST dan dikonfirmasi terlebih dahulu.
- Halaman publik tidak menampilkan biodata maupun status seleksi pendaftar.

## 10. Tampilan Aplikasi

### Halaman Publik

**Beranda**

![Beranda](screenshots/beranda.png)

**Program Keahlian**

![Program Keahlian](screenshots/jurusan.png)

**Kontak dan Lokasi**

![Kontak](screenshots/kontak.png)

**Data Pendaftar**

![Data Pendaftar](screenshots/pendaftar.png)

### Registrasi dan Login

**Registrasi Akun**

![Registrasi](screenshots/registrasi.png)

**Login**

![Login](screenshots/login.png)

### Siswa

**Dashboard Siswa (belum mendaftar)**

![Dashboard Siswa Belum Mendaftar](screenshots/siswa-belum.png)

**Formulir Pendaftaran**

![Formulir Pendaftaran](screenshots/pendaftaran.png)

**Dashboard Siswa (status Menunggu)**

![Dashboard Siswa Menunggu](screenshots/siswa-menunggu.png)

**Dashboard Siswa (status Diterima)**

![Dashboard Siswa Diterima](screenshots/siswa-diterima.png)

### Admin

**Dashboard Admin**

![Dashboard Admin](screenshots/dashboard.png)

**Edit Data Siswa**

![Edit Data Siswa](screenshots/edit-siswa.png)

**Ubah Status Pendaftaran**

![Ubah Status](screenshots/ubah-status.png)

---

**Source Code:** (isi link repo GitHub)
**Link localhost:** http://localhost/ppdb_smk_coding2/

