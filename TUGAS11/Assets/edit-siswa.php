<?php
include("../config.php");
wajib_role('admin', '../login.php');

$id = (int) ($_GET['id'] ?? 0);
$p = ambil_satu(q($db, "SELECT p.id, p.id_jurusan, s.* FROM pendaftaran p JOIN siswa s ON s.id = p.id_siswa WHERE p.id = ?", "i", [$id]));
if (!$p) {
    die("Data pendaftaran tidak ditemukan.");
}
$jurusan = ambil_semua(q($db, "SELECT id, kode, nama FROM jurusan ORDER BY id"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Data Siswa | PPDB SMK Coding</title>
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
        <h1>Edit Data Siswa</h1>
        <p class="redup">Perbarui biodata dan pilihan program keahlian.</p>

        <div class="kartu kartu-form kiri">
            <form action="update-siswa.php" method="POST">
                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">

                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="64" value="<?= e($p['nama_lengkap']) ?>" required>

                <div class="grid-2 rapat">
                    <div>
                        <label for="no_hp">Nomor HP</label>
                        <input type="text" id="no_hp" name="no_hp" maxlength="20" value="<?= e($p['no_hp']) ?>" required>
                    </div>
                    <div>
                        <label for="agama">Agama</label>
                        <select id="agama" name="agama">
                            <?php foreach ($daftar_agama as $a): ?>
                                <option <?= $p['agama'] === $a ? 'selected' : '' ?>><?= e($a) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" maxlength="255" required><?= e($p['alamat']) ?></textarea>

                <label>Jenis Kelamin</label>
                <div class="baris-radio">
                    <label><input type="radio" name="jenis_kelamin" value="Laki-laki" <?= $p['jenis_kelamin'] === 'Laki-laki' ? 'checked' : '' ?> required> Laki-laki</label>
                    <label><input type="radio" name="jenis_kelamin" value="Perempuan" <?= $p['jenis_kelamin'] === 'Perempuan' ? 'checked' : '' ?>> Perempuan</label>
                </div>

                <label for="sekolah_asal">Sekolah Asal</label>
                <input type="text" id="sekolah_asal" name="sekolah_asal" maxlength="64" value="<?= e($p['sekolah_asal']) ?>" required>

                <label for="id_jurusan">Program Keahlian</label>
                <select id="id_jurusan" name="id_jurusan" required>
                    <?php foreach ($jurusan as $j): ?>
                        <option value="<?= (int) $j['id'] ?>" <?= (int) $p['id_jurusan'] === (int) $j['id'] ? 'selected' : '' ?>><?= e($j['kode']) ?> - <?= e($j['nama']) ?></option>
                    <?php endforeach; ?>
                </select>

                <div class="baris-tombol">
                    <button class="tombol" type="submit">Simpan Perubahan</button>
                    <a class="tombol tombol-outline" href="index.php">Batal</a>
                </div>
            </form>
        </div>
    </main>
    <script src="../assets/js/app.js"></script>
</body>
</html>
