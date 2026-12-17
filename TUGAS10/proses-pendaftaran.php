<?php
include("config.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['daftar'])) {
    die("Akses dilarang...");
}

$nama = trim($_POST['nama']);
$alamat = trim($_POST['alamat']);
$jk = $_POST['jenis_kelamin'];
$agama = $_POST['agama'];
$sekolah = trim($_POST['sekolah_asal']);

// Admin yang menambah data kembali ke dashboard, pengunjung kembali ke beranda
$dari_admin = is_admin() && ($_POST['asal'] ?? '') === 'admin';

$valid = $nama !== '' && $alamat !== '' && $sekolah !== ''
    && in_array($jk, ['Laki-laki', 'Perempuan'], true)
    && in_array($agama, $daftar_agama, true);

$berhasil = false;
if ($valid) {
    $stmt = mysqli_prepare($db, "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $jk, $agama, $sekolah);
    $berhasil = mysqli_stmt_execute($stmt);
}

if ($dari_admin) {
    header('Location: admin/index.php?pesan=' . ($berhasil ? 'ditambah' : 'gagal'));
} else {
    header('Location: index.php?status=' . ($berhasil ? 'sukses' : 'gagal'));
}
exit;
