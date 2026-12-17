<?php
include("config.php");
wajib_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['simpan'])) {
    die("Akses dilarang...");
}

$id = (int) $_POST['id'];
$nama = trim($_POST['nama']);
$alamat = trim($_POST['alamat']);
$jk = $_POST['jenis_kelamin'];
$agama = $_POST['agama'];
$sekolah = trim($_POST['sekolah_asal']);

$valid = $nama !== '' && $alamat !== '' && $sekolah !== ''
    && in_array($jk, ['Laki-laki', 'Perempuan'], true)
    && in_array($agama, $daftar_agama, true);

if (!$valid) {
    header('Location: admin/index.php?pesan=gagal');
    exit;
}

$stmt = mysqli_prepare($db, "UPDATE calon_siswa SET nama=?, alamat=?, jenis_kelamin=?, agama=?, sekolah_asal=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "sssssi", $nama, $alamat, $jk, $agama, $sekolah, $id);
$ok = mysqli_stmt_execute($stmt);

header('Location: admin/index.php?pesan=' . ($ok ? 'diubah' : 'gagal'));
exit;
