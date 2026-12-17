<?php
include("../config.php");
wajib_role('admin', '../login.php');

// ---------- Proses simpan perubahan status ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $catatan = trim($_POST['catatan'] ?? '');

    if (!in_array($status, $daftar_status, true)) {
        header('Location: index.php?pesan=gagal');
        exit;
    }

    try {
        mysqli_begin_transaction($db);
        $p = ambil_satu(q($db, "SELECT p.status, j.nama AS jurusan FROM pendaftaran p JOIN jurusan j ON j.id = p.id_jurusan WHERE p.id = ? FOR UPDATE", "i", [$id]));
        if (!$p) {
            throw new Exception("Data tidak ditemukan");
        }
        if ($catatan === '') {
            $catatan = catatan_otomatis($status, $p['jurusan']);
        }
        $catatan = potong($catatan, 255);

        q($db, "UPDATE pendaftaran SET status = ?, catatan = ? WHERE id = ?", "ssi", [$status, $catatan, $id]);
        q($db, "INSERT INTO riwayat_status (id_pendaftaran, id_admin, status_lama, status_baru, catatan) VALUES (?, ?, ?, ?, ?)",
            "iisss", [$id, $_SESSION['user_id'], $p['status'], $status, $catatan]);
        mysqli_commit($db);
        header('Location: index.php?pesan=status');
    } catch (Throwable $ex) {
        mysqli_rollback($db);
        header('Location: index.php?pesan=gagal');
    }
    exit;
}

// ---------- Tampilkan form ----------
$id = (int) ($_GET['id'] ?? 0);
$p = ambil_satu(q($db, "SELECT p.id, p.status, p.catatan, p.tanggal_daftar, s.nama_lengkap, s.sekolah_asal, j.kode, j.nama AS jurusan
    FROM pendaftaran p
    JOIN siswa s ON s.id = p.id_siswa
    JOIN jurusan j ON j.id = p.id_jurusan
    WHERE p.id = ?", "i", [$id]));
if (!$p) {
    die("Data pendaftaran tidak ditemukan.");
}
$riwayat = ambil_semua(q($db, "SELECT r.status_lama, r.status_baru, r.catatan, r.waktu, u.nama AS admin
    FROM riwayat_status r LEFT JOIN users u ON u.id = r.id_admin
    WHERE r.id_pendaftaran = ? ORDER BY r.id DESC", "i", [$id]));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ubah Status | PPDB SMK Coding</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body class="admin">
    <aside class="sidebar">
        <div class="sidebar-logo">PPDB<br><span>Admin</span></div>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="../list-siswa.php">Data Pendaftar</a>
            <a href="../index.php">Lihat Website</a>
            <a href="../logout.php">Logout</a>
        </nav>
    </aside>

    <main class="konten">
        <h1>Ubah Status Pendaftaran</h1>
        <p class="redup"><?= e($p['nama_lengkap']) ?> &middot; <?= e($p['sekolah_asal']) ?> &middot; <span class="kode"><?= e($p['kode']) ?></span> <?= e($p['jurusan']) ?></p>

        <div class="grid-2 atas">
            <div class="kartu">
                <h3>Verifikasi</h3>
                <p>Status saat ini: <?= badge($p['status']) ?></p>
                <form action="ubah-status.php" method="POST">
                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">

                    <label for="status">Status Baru</label>
                    <select id="status" name="status">
                        <?php foreach ($daftar_status as $st): ?>
                            <option <?= $p['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label for="catatan">Catatan untuk siswa</label>
                    <textarea id="catatan" name="catatan" rows="5" maxlength="255" data-jurusan="<?= e($p['jurusan']) ?>"><?= e($p['catatan']) ?></textarea>
                    <p class="redup kecil">Catatan terisi otomatis sesuai status dan boleh diedit. Jika dikosongkan, catatan otomatis dipakai.</p>

                    <div class="baris-tombol">
                        <button class="tombol" type="submit">Simpan Status</button>
                        <a class="tombol tombol-outline" href="index.php">Batal</a>
                    </div>
                </form>
            </div>

            <div class="kartu">
                <h3>Riwayat Perubahan</h3>
                <ul class="timeline">
                    <?php foreach ($riwayat as $r): ?>
                        <li>
                            <div>
                                <?php if ($r['status_lama']): ?><?= badge($r['status_lama']) ?> &rarr; <?php endif; ?><?= badge($r['status_baru']) ?>
                            </div>
                            <p class="redup kecil"><?= e(tanggal_id($r['waktu'], true)) ?> &middot; <?= e($r['admin'] ?? 'Sistem') ?></p>
                            <p><?= e($r['catatan']) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </main>
    <script src="../assets/js/app.js"></script>
</body>
</html>
