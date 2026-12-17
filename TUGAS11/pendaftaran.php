<?php
include("config.php");
wajib_role('siswa', 'login.php');

$id_user = $_SESSION['user_id'];

// Satu akun hanya boleh mendaftar sekali
$sudah = ambil_satu(q($db, "SELECT p.id FROM pendaftaran p JOIN siswa s ON s.id = p.id_siswa WHERE s.id_user = ?", "i", [$id_user]));
if ($sudah) {
    header('Location: siswa/index.php');
    exit;
}

$jurusan = ambil_semua(q($db, "SELECT id, kode, nama FROM jurusan ORDER BY id"));
$error = [];
$d = ambil_biodata(['nama_lengkap' => $_SESSION['nama']]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = ambil_biodata($_POST);
    $error = cek_biodata($d, $db);

    if (!$error) {
        try {
            mysqli_begin_transaction($db);
            q($db, "INSERT INTO siswa (id_user, nama_lengkap, no_hp, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?, ?, ?, ?, ?, ?, ?)",
                "issssss", [$id_user, $d['nama_lengkap'], $d['no_hp'], $d['alamat'], $d['jenis_kelamin'], $d['agama'], $d['sekolah_asal']]);
            $id_siswa = mysqli_insert_id($db);

            $nama_jurusan = ambil_satu(q($db, "SELECT nama FROM jurusan WHERE id = ?", "i", [$d['id_jurusan']]))['nama'];
            $catatan = catatan_otomatis('Menunggu', $nama_jurusan);
            q($db, "INSERT INTO pendaftaran (id_siswa, id_jurusan, status, catatan) VALUES (?, ?, 'Menunggu', ?)",
                "iis", [$id_siswa, $d['id_jurusan'], $catatan]);
            $id_pendaftaran = mysqli_insert_id($db);

            q($db, "INSERT INTO riwayat_status (id_pendaftaran, id_admin, status_lama, status_baru, catatan) VALUES (?, NULL, NULL, 'Menunggu', ?)",
                "is", [$id_pendaftaran, $catatan]);
            mysqli_commit($db);

            header('Location: siswa/index.php?pesan=terkirim');
            exit;
        } catch (Throwable $ex) {
            mysqli_rollback($db);
            $error[] = "Pendaftaran gagal disimpan, silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulir Pendaftaran | PPDB SMK Coding</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?= render_navbar() ?>

    <main class="kartu kartu-form">
        <h1>Formulir Pendaftaran</h1>
        <p class="redup">Lengkapi biodata dan pilih program keahlian. Data hanya bisa dikirim satu kali.</p>

        <?php foreach ($error as $pesan): ?>
            <p class="notif notif-err"><?= e($pesan) ?></p>
        <?php endforeach; ?>

        <form method="POST">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="64" value="<?= e($d['nama_lengkap']) ?>" required>

            <div class="grid-2 rapat">
                <div>
                    <label for="no_hp">Nomor HP</label>
                    <input type="text" id="no_hp" name="no_hp" maxlength="20" value="<?= e($d['no_hp']) ?>" required>
                </div>
                <div>
                    <label for="agama">Agama</label>
                    <select id="agama" name="agama">
                        <?php foreach ($daftar_agama as $a): ?>
                            <option <?= $d['agama'] === $a ? 'selected' : '' ?>><?= e($a) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" maxlength="255" required><?= e($d['alamat']) ?></textarea>

            <label>Jenis Kelamin</label>
            <div class="baris-radio">
                <label><input type="radio" name="jenis_kelamin" value="Laki-laki" <?= $d['jenis_kelamin'] === 'Laki-laki' ? 'checked' : '' ?> required> Laki-laki</label>
                <label><input type="radio" name="jenis_kelamin" value="Perempuan" <?= $d['jenis_kelamin'] === 'Perempuan' ? 'checked' : '' ?>> Perempuan</label>
            </div>

            <label for="sekolah_asal">Sekolah Asal</label>
            <input type="text" id="sekolah_asal" name="sekolah_asal" maxlength="64" value="<?= e($d['sekolah_asal']) ?>" required>

            <label for="id_jurusan">Program Keahlian</label>
            <select id="id_jurusan" name="id_jurusan" required>
                <option value="">-- Pilih program keahlian --</option>
                <?php foreach ($jurusan as $j): ?>
                    <option value="<?= (int) $j['id'] ?>" <?= $d['id_jurusan'] === (int) $j['id'] ? 'selected' : '' ?>><?= e($j['kode']) ?> - <?= e($j['nama']) ?></option>
                <?php endforeach; ?>
            </select>

            <button class="tombol" type="submit">Kirim Pendaftaran</button>
        </form>
    </main>

    <script src="assets/js/app.js"></script>
</body>
</html>
