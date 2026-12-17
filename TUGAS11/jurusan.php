<?php
include("config.php");
$jurusan = ambil_semua(q($db, "SELECT j.*, COUNT(p.id) AS peminat FROM jurusan j LEFT JOIN pendaftaran p ON p.id_jurusan = j.id GROUP BY j.id ORDER BY j.id"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Program Keahlian | PPDB SMK Coding</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?= render_navbar('jurusan') ?>

    <main class="isi">
        <h1>Program Keahlian</h1>
        <p class="redup">SMK Coding membuka tiga program keahlian pada penerimaan siswa baru tahun ini.</p>

        <?php foreach ($jurusan as $j): ?>
            <article class="kartu jurusan-item">
                <div class="kode kode-besar"><?= e($j['kode']) ?></div>
                <div>
                    <h2><?= e($j['nama']) ?></h2>
                    <p><?= e($j['deskripsi']) ?></p>
                    <p class="redup">Peminat saat ini: <strong><?= (int) $j['peminat'] ?></strong> pendaftar</p>
                </div>
            </article>
        <?php endforeach; ?>

        <a class="tombol" href="<?= is_siswa() ? 'pendaftaran.php' : 'registrasi.php' ?>">Daftar Sekarang</a>
    </main>

    <footer>&copy; <?= date('Y') ?> PPDB Online SMK Coding</footer>
    <script src="assets/js/app.js"></script>
</body>
</html>
