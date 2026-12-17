<?php
include("config.php");
// Halaman publik: hanya nama, jurusan, dan tanggal daftar (biodata & status tidak ditampilkan)
$data = ambil_semua(q($db, "SELECT s.nama_lengkap, j.kode, j.nama AS jurusan, p.tanggal_daftar
    FROM pendaftaran p
    JOIN siswa s ON s.id = p.id_siswa
    JOIN jurusan j ON j.id = p.id_jurusan
    ORDER BY p.tanggal_daftar DESC, p.id DESC"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pendaftar | PPDB SMK Coding</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?= render_navbar('pendaftar') ?>

    <main class="isi">
        <h1>Data Pendaftar</h1>
        <p class="redup">Total pendaftar: <strong><?= count($data) ?></strong></p>

        <div class="tabel-wrap">
            <table>
                <thead>
                    <tr><th>No</th><th>Nama</th><th>Program Keahlian</th><th>Tanggal Daftar</th></tr>
                </thead>
                <tbody>
                <?php foreach ($data as $i => $d): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= e($d['nama_lengkap']) ?></td>
                        <td><span class="kode"><?= e($d['kode']) ?></span> <?= e($d['jurusan']) ?></td>
                        <td><?= e(tanggal_id($d['tanggal_daftar'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$data): ?>
                    <tr><td colspan="4" class="kosong">Belum ada pendaftar.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer>&copy; <?= date('Y') ?> PPDB Online SMK Coding</footer>
    <script src="assets/js/app.js"></script>
</body>
</html>
