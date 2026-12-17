<?php
include("../config.php");
wajib_role('siswa', '../login.php');

$p = ambil_satu(q($db, "SELECT s.*, p.id AS id_pendaftaran, p.status, p.catatan, p.tanggal_daftar, j.kode, j.nama AS jurusan
    FROM siswa s
    JOIN pendaftaran p ON p.id_siswa = s.id
    JOIN jurusan j ON j.id = p.id_jurusan
    WHERE s.id_user = ?", "i", [$_SESSION['user_id']]));

$riwayat = $p ? ambil_semua(q($db, "SELECT status_lama, status_baru, catatan, waktu FROM riwayat_status WHERE id_pendaftaran = ? ORDER BY id DESC", "i", [$p['id_pendaftaran']])) : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Siswa | PPDB SMK Coding</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?= render_navbar('', '../') ?>

    <main class="isi">
        <h1>Halo, <?= e($_SESSION['nama']) ?></h1>
        <p class="redup">Dashboard siswa PPDB SMK Coding</p>

        <?php if (($_GET['pesan'] ?? '') === 'terkirim'): ?>
            <p class="notif notif-ok">Pendaftaran berhasil dikirim. Pantau statusnya di halaman ini.</p>
        <?php endif; ?>

        <?php if (!$p): ?>
            <div class="kartu kosong-kartu">
                <h3>Kamu belum mengisi formulir pendaftaran</h3>
                <p>Lengkapi biodata dan pilih program keahlian untuk mulai mendaftar.</p>
                <a class="tombol" href="../pendaftaran.php">Isi Formulir Pendaftaran</a>
            </div>
        <?php else: ?>
            <div class="kartu status-kartu status-<?= strtolower($p['status']) ?>">
                <div>
                    <span class="redup">Status Seleksi</span>
                    <div class="status-besar"><?= badge($p['status']) ?></div>
                </div>
                <div class="status-catatan">
                    <span class="redup">Catatan dari panitia</span>
                    <p><?= e($p['catatan']) ?></p>
                </div>
            </div>

            <div class="grid-2">
                <div class="kartu">
                    <h3>Biodata</h3>
                    <dl class="info-list">
                        <dt>Nama Lengkap</dt><dd><?= e($p['nama_lengkap']) ?></dd>
                        <dt>Nomor HP</dt><dd><?= e($p['no_hp']) ?></dd>
                        <dt>Alamat</dt><dd><?= e($p['alamat']) ?></dd>
                        <dt>Jenis Kelamin / Agama</dt><dd><?= e($p['jenis_kelamin']) ?> / <?= e($p['agama']) ?></dd>
                        <dt>Sekolah Asal</dt><dd><?= e($p['sekolah_asal']) ?></dd>
                    </dl>
                </div>
                <div class="kartu">
                    <h3>Pendaftaran</h3>
                    <dl class="info-list">
                        <dt>Program Keahlian</dt><dd><span class="kode"><?= e($p['kode']) ?></span> <?= e($p['jurusan']) ?></dd>
                        <dt>Tanggal Daftar</dt><dd><?= e(tanggal_id($p['tanggal_daftar'], true)) ?></dd>
                        <dt>Nomor Pendaftaran</dt><dd>PPDB-<?= str_pad($p['id_pendaftaran'], 4, '0', STR_PAD_LEFT) ?></dd>
                    </dl>
                </div>
            </div>

            <div class="kartu">
                <h3>Riwayat Status</h3>
                <ul class="timeline">
                    <?php foreach ($riwayat as $r): ?>
                        <li>
                            <div><?= badge($r['status_baru']) ?> <span class="redup"><?= e(tanggal_id($r['waktu'], true)) ?></span></div>
                            <p><?= e($r['catatan']) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </main>

    <footer>&copy; <?= date('Y') ?> PPDB Online SMK Coding</footer>
    <script src="../assets/js/app.js"></script>
</body>
</html>
