<?php
include("config.php");
$jurusan = ambil_semua(q($db, "SELECT * FROM jurusan ORDER BY id"));
$total = ambil_satu(q($db, "SELECT COUNT(*) AS n FROM pendaftaran"))['n'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PPDB Online | SMK Coding</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?= render_navbar('beranda') ?>

    <section class="hero">
        <p class="kicker">Penerimaan Peserta Didik Baru</p>
        <h1>Daftar ke SMK Coding,<br>pantau hasilnya dari rumah.</h1>
        <p>Buat akun, isi biodata, pilih program keahlian, lalu lihat status seleksimu langsung di dashboard.</p>
        <a class="tombol" href="registrasi.php">Daftar Akun Sekarang</a>
        <a class="tombol tombol-outline" href="jurusan.php">Lihat Program Keahlian</a>
        <p class="redup" style="margin-top:22px"><strong><?= (int) $total ?></strong> calon siswa sudah mendaftar</p>
    </section>

    <section class="isi">
        <h2>Program Keahlian</h2>
        <div class="grid-3">
            <?php foreach ($jurusan as $j): ?>
                <div class="kartu">
                    <span class="kode"><?= e($j['kode']) ?></span>
                    <h3><?= e($j['nama']) ?></h3>
                    <p><?= e(ringkas($j['deskripsi'], 110)) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="isi">
        <h2>Alur Pendaftaran</h2>
        <div class="grid-4">
            <div class="langkah"><span>1</span><h3>Buat Akun</h3><p>Registrasi dengan email dan password.</p></div>
            <div class="langkah"><span>2</span><h3>Isi Biodata</h3><p>Lengkapi data diri dan pilih jurusan.</p></div>
            <div class="langkah"><span>3</span><h3>Verifikasi</h3><p>Panitia memeriksa dan memperbarui status.</p></div>
            <div class="langkah"><span>4</span><h3>Lihat Hasil</h3><p>Status seleksi tampil di dashboard siswa.</p></div>
        </div>
    </section>

    <footer>&copy; <?= date('Y') ?> PPDB Online SMK Coding</footer>
    <script src="assets/js/app.js"></script>
</body>
</html>
