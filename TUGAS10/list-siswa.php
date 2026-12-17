<?php
include("config.php");
// Halaman publik: hanya nama dan tanggal daftar (data pribadi lain tidak ditampilkan)
$query = mysqli_query($db, "SELECT nama, tanggal_daftar FROM calon_siswa ORDER BY tanggal_daftar DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pendaftar | PPDB SMK Coding</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="navbar">
        <a class="logo" href="index.php">PPDB <span>SMK Coding</span></a>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="form-daftar.php">Daftar</a>
            <a href="list-siswa.php">Pendaftar</a>
            <?php if (is_admin()): ?>
                <a class="tombol-kecil" href="admin/index.php">Dashboard</a>
            <?php else: ?>
                <a class="tombol-kecil" href="login.php">Login Admin</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="isi">
        <h1>Daftar Calon Siswa</h1>
        <p class="redup">Total pendaftar: <strong><?= mysqli_num_rows($query) ?></strong></p>

        <div class="tabel-wrap">
            <table>
                <thead>
                    <tr><th>No</th><th>Nama</th><th>Tanggal Daftar</th></tr>
                </thead>
                <tbody>
                <?php $no = 1; while ($s = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= e($s['nama']) ?></td>
                        <td><?= e(date('d M Y, H:i', strtotime($s['tanggal_daftar']))) ?></td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($no === 1): ?>
                    <tr><td colspan="3" class="kosong">Belum ada pendaftar.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
