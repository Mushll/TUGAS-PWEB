<?php
include("../config.php");
wajib_role('admin', '../login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses dilarang...");
}

$id = (int) ($_POST['id'] ?? 0);
$d = ambil_biodata($_POST);

if (cek_biodata($d, $db)) {
    header('Location: index.php?pesan=gagal');
    exit;
}

try {
    mysqli_begin_transaction($db);
    $p = ambil_satu(q($db, "SELECT id_siswa FROM pendaftaran WHERE id = ? FOR UPDATE", "i", [$id]));
    if (!$p) {
        throw new Exception("Data tidak ditemukan");
    }
    q($db, "UPDATE siswa SET nama_lengkap=?, no_hp=?, alamat=?, jenis_kelamin=?, agama=?, sekolah_asal=? WHERE id=?",
        "ssssssi", [$d['nama_lengkap'], $d['no_hp'], $d['alamat'], $d['jenis_kelamin'], $d['agama'], $d['sekolah_asal'], $p['id_siswa']]);
    q($db, "UPDATE pendaftaran SET id_jurusan=? WHERE id=?", "ii", [$d['id_jurusan'], $id]);
    mysqli_commit($db);
    header('Location: index.php?pesan=diperbarui');
} catch (Throwable $ex) {
    mysqli_rollback($db);
    header('Location: index.php?pesan=gagal');
}
exit;
