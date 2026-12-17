<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PPDB Online | SMK Coding</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="navbar">
        <a class="logo" href="index.php">PPDB <span>SMK Coding</span></a>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="#informasi">Informasi</a>
            <a href="form-daftar.php">Daftar</a>
            <a href="list-siswa.php">Pendaftar</a>
            <?php if (is_admin()): ?>
                <a class="tombol-kecil" href="admin/index.php">Dashboard</a>
            <?php else: ?>
                <a class="tombol-kecil" href="login.php">Login Admin</a>
            <?php endif; ?>
        </nav>
    </header>

    <?php if (isset($_GET['status'])): ?>
        <div class="notif <?= $_GET['status'] === 'sukses' ? 'notif-ok' : 'notif-err' ?>">
            <?= $_GET['status'] === 'sukses' ? 'Pendaftaran berhasil! Data kamu sudah tersimpan.' : 'Pendaftaran gagal, silakan coba lagi.' ?>
        </div>
    <?php endif; ?>

    <section class="hero">
        <p class="kicker">Penerimaan Peserta Didik Baru</p>
        <h1>Daftar ke SMK Coding,<br>langsung dari rumah.</h1>
        <p>Isi formulir secara online, tanpa antre dan tanpa berkas kertas.</p>
        <a class="tombol" href="form-daftar.php">Daftar Sekarang</a>
        <a class="tombol tombol-outline" href="list-siswa.php">Lihat Pendaftar</a>
    </section>

    <section id="informasi" class="isi">
        <h2>Informasi Pendaftaran</h2>
        <div class="grid-3">
            <div class="kartu">
                <h3>1. Isi Formulir</h3>
                <p>Masukkan nama, alamat, jenis kelamin, agama, dan sekolah asal.</p>
            </div>
            <div class="kartu">
                <h3>2. Data Tersimpan</h3>
                <p>Data langsung masuk ke database dan kamu akan melihat notifikasi hasilnya.</p>
            </div>
            <div class="kartu">
                <h3>3. Cek Daftar</h3>
                <p>Nama kamu akan muncul di halaman pendaftar setelah berhasil mendaftar.</p>
            </div>
        </div>
    </section>

    <footer>&copy; <?= date('Y') ?> PPDB Online SMK Coding</footer>
</body>
</html>
