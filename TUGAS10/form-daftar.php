<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulir Pendaftaran | PPDB SMK Coding</title>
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

    <main class="kartu kartu-form">
        <h1>Formulir Pendaftaran</h1>
        <form action="proses-pendaftaran.php" method="POST">
            <?php if (is_admin()): ?>
                <input type="hidden" name="asal" value="admin">
            <?php endif; ?>

            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" maxlength="64" required>

            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" maxlength="255" rows="3" required></textarea>

            <label>Jenis Kelamin</label>
            <div class="baris-radio">
                <label><input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki</label>
                <label><input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan</label>
            </div>

            <label for="agama">Agama</label>
            <select id="agama" name="agama">
                <?php foreach ($daftar_agama as $a): ?>
                    <option><?= e($a) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="sekolah_asal">Sekolah Asal</label>
            <input type="text" id="sekolah_asal" name="sekolah_asal" maxlength="64" required>

            <button class="tombol" type="submit" name="daftar">Kirim Pendaftaran</button>
        </form>
    </main>
</body>
</html>
