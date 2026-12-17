<?php
include("../config.php");
wajib_admin('../login.php');

$total = mysqli_fetch_row(mysqli_query($db, "SELECT COUNT(*) FROM calon_siswa"))[0];
$hari_ini = mysqli_fetch_row(mysqli_query($db, "SELECT COUNT(*) FROM calon_siswa WHERE DATE(tanggal_daftar) = CURDATE()"))[0];
$query = mysqli_query($db, "SELECT * FROM calon_siswa ORDER BY id DESC");

$daftar_pesan = [
    'ditambah' => ['Data siswa berhasil ditambahkan.', 'ok'],
    'diubah'   => ['Data siswa berhasil diperbarui.', 'ok'],
    'dihapus'  => ['Data siswa berhasil dihapus.', 'ok'],
    'gagal'    => ['Terjadi kesalahan, data tidak tersimpan.', 'err'],
];
$pesan = $daftar_pesan[$_GET['pesan'] ?? ''] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin | PPDB SMK Coding</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body class="admin">
    <aside class="sidebar">
        <div class="sidebar-logo">PPDB<br><span>Admin</span></div>
        <nav>
            <a class="aktif" href="index.php">Dashboard</a>
            <a href="../form-daftar.php">Tambah Data</a>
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
            <div class="stat">
                <span>Total Pendaftar</span>
                <strong><?= (int) $total ?></strong>
            </div>
            <div class="stat">
                <span>Mendaftar Hari Ini</span>
                <strong><?= (int) $hari_ini ?></strong>
            </div>
        </div>

        <div class="judul-tabel">
            <h2>Data Calon Siswa</h2>
            <a class="tombol" href="../form-daftar.php">+ Tambah Data</a>
        </div>

        <div class="tabel-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th><th>Nama</th><th>Alamat</th><th>Jenis Kelamin</th>
                        <th>Agama</th><th>Sekolah Asal</th><th>Tanggal Daftar</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no = 1; while ($s = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= e($s['nama']) ?></td>
                        <td><?= e($s['alamat']) ?></td>
                        <td><?= e($s['jenis_kelamin']) ?></td>
                        <td><?= e($s['agama']) ?></td>
                        <td><?= e($s['sekolah_asal']) ?></td>
                        <td><?= e(date('d/m/Y', strtotime($s['tanggal_daftar']))) ?></td>
                        <td class="aksi">
                            <a class="link-edit" href="../form-edit.php?id=<?= (int) $s['id'] ?>">Edit</a>
                            <form action="../hapus.php" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                                <button type="submit" class="link-hapus">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($no === 1): ?>
                    <tr><td colspan="8" class="kosong">Belum ada data pendaftar.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
