<?php
include("../config.php");
wajib_role('admin', '../login.php');

// Statistik per status
$hitung = ['Menunggu' => 0, 'Diterima' => 0, 'Ditolak' => 0];
foreach (ambil_semua(q($db, "SELECT status, COUNT(*) AS n FROM pendaftaran GROUP BY status")) as $r) {
    $hitung[$r['status']] = (int) $r['n'];
}
$total = array_sum($hitung);

$per_jurusan = ambil_semua(q($db, "SELECT j.kode, j.nama, COUNT(p.id) AS n FROM jurusan j LEFT JOIN pendaftaran p ON p.id_jurusan = j.id GROUP BY j.id ORDER BY j.id"));

// Filter status (opsional)
$filter = $_GET['status'] ?? '';
$sql = "SELECT p.id, s.nama_lengkap, s.sekolah_asal, j.kode, p.status, p.tanggal_daftar
    FROM pendaftaran p
    JOIN siswa s ON s.id = p.id_siswa
    JOIN jurusan j ON j.id = p.id_jurusan";
if (in_array($filter, $daftar_status, true)) {
    $data = ambil_semua(q($db, "$sql WHERE p.status = ? ORDER BY p.id DESC", "s", [$filter]));
} else {
    $filter = '';
    $data = ambil_semua(q($db, "$sql ORDER BY p.id DESC"));
}

$daftar_pesan = [
    'status'     => ['Status pendaftaran berhasil diperbarui dan riwayat tersimpan.', 'ok'],
    'diperbarui' => ['Data siswa berhasil diperbarui.', 'ok'],
    'dihapus'    => ['Data pendaftaran berhasil dihapus.', 'ok'],
    'gagal'      => ['Terjadi kesalahan, perubahan tidak tersimpan.', 'err'],
];
$pesan = $daftar_pesan[$_GET['pesan'] ?? ''] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin | PPDB SMK Coding</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body class="admin">
    <aside class="sidebar">
        <div class="sidebar-logo">PPDB<br><span>Admin</span></div>
        <nav>
            <a class="aktif" href="index.php">Dashboard</a>
            <a href="../list-siswa.php">Data Pendaftar</a>
            <a href="../index.php">Lihat Website</a>
            <a href="../logout.php">Logout</a>
        </nav>
    </aside>

    <main class="konten">
        <h1>Dashboard</h1>
        <p class="redup">Halo, <?= e($_SESSION['nama']) ?>.</p>

        <?php if ($pesan): ?>
            <div class="notif notif-<?= $pesan[1] ?>"><?= e($pesan[0]) ?></div>
        <?php endif; ?>

        <div class="statistik">
            <div class="stat"><span>Total Pendaftar</span><strong><?= $total ?></strong></div>
            <div class="stat stat-menunggu"><span>Menunggu</span><strong><?= $hitung['Menunggu'] ?></strong></div>
            <div class="stat stat-diterima"><span>Diterima</span><strong><?= $hitung['Diterima'] ?></strong></div>
            <div class="stat stat-ditolak"><span>Ditolak</span><strong><?= $hitung['Ditolak'] ?></strong></div>
        </div>

        <div class="per-jurusan">
            <?php foreach ($per_jurusan as $j): ?>
                <span class="chip"><strong><?= e($j['kode']) ?></strong> <?= (int) $j['n'] ?> pendaftar</span>
            <?php endforeach; ?>
        </div>

        <div class="judul-tabel">
            <h2>Data Pendaftar</h2>
            <div class="filter">
                <a class="<?= $filter === '' ? 'aktif' : '' ?>" href="index.php">Semua</a>
                <?php foreach ($daftar_status as $st): ?>
                    <a class="<?= $filter === $st ? 'aktif' : '' ?>" href="index.php?status=<?= urlencode($st) ?>"><?= e($st) ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="tabel-wrap">
            <table>
                <thead>
                    <tr><th>No</th><th>Nama</th><th>Sekolah Asal</th><th>Jurusan</th><th>Status</th><th>Tanggal Daftar</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                <?php foreach ($data as $i => $d): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= e($d['nama_lengkap']) ?></td>
                        <td><?= e($d['sekolah_asal']) ?></td>
                        <td><span class="kode"><?= e($d['kode']) ?></span></td>
                        <td><?= badge($d['status']) ?></td>
                        <td><?= e(tanggal_id($d['tanggal_daftar'])) ?></td>
                        <td class="aksi">
                            <a class="link-status" href="ubah-status.php?id=<?= (int) $d['id'] ?>">Status</a>
                            <a class="link-edit" href="edit-siswa.php?id=<?= (int) $d['id'] ?>">Edit</a>
                            <form action="hapus-pendaftaran.php" method="POST" data-confirm="Hapus data pendaftaran <?= e($d['nama_lengkap']) ?>? Biodata dan riwayat statusnya ikut terhapus.">
                                <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                                <button type="submit" class="link-hapus">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$data): ?>
                    <tr><td colspan="7" class="kosong">Tidak ada data pendaftar.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
    <script src="../assets/js/app.js"></script>
</body>
</html>
