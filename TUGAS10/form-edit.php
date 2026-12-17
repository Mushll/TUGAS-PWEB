<?php
include("config.php");
wajib_admin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = mysqli_prepare($db, "SELECT * FROM calon_siswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$siswa = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$siswa) {
    die("Data tidak ditemukan...");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Data | PPDB SMK Coding</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="halaman-tengah">
    <main class="kartu kartu-form">
        <h1>Edit Data Siswa</h1>
        <form action="proses-edit.php" method="POST">
            <input type="hidden" name="id" value="<?= (int) $siswa['id'] ?>">

            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" maxlength="64" value="<?= e($siswa['nama']) ?>" required>

            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" maxlength="255" rows="3" required><?= e($siswa['alamat']) ?></textarea>

            <label>Jenis Kelamin</label>
            <div class="baris-radio">
                <label><input type="radio" name="jenis_kelamin" value="Laki-laki" <?= $siswa['jenis_kelamin'] === 'Laki-laki' ? 'checked' : '' ?> required> Laki-laki</label>
                <label><input type="radio" name="jenis_kelamin" value="Perempuan" <?= $siswa['jenis_kelamin'] === 'Perempuan' ? 'checked' : '' ?>> Perempuan</label>
            </div>

            <label for="agama">Agama</label>
            <select id="agama" name="agama">
                <?php foreach ($daftar_agama as $a): ?>
                    <option <?= $siswa['agama'] === $a ? 'selected' : '' ?>><?= e($a) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="sekolah_asal">Sekolah Asal</label>
            <input type="text" id="sekolah_asal" name="sekolah_asal" maxlength="64" value="<?= e($siswa['sekolah_asal']) ?>" required>

            <div class="baris-tombol">
                <button class="tombol" type="submit" name="simpan">Simpan Perubahan</button>
                <a class="tombol tombol-outline" href="admin/index.php">Batal</a>
            </div>
        </form>
    </main>
</body>
</html>
