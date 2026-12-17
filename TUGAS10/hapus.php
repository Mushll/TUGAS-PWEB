<?php
include("config.php");
wajib_admin();

// Penghapusan lewat POST (dari tombol di dashboard) supaya tidak terhapus hanya karena membuka link
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    die("Akses dilarang...");
}

$id = (int) $_POST['id'];
$stmt = mysqli_prepare($db, "DELETE FROM calon_siswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
$ok = mysqli_stmt_execute($stmt);

header('Location: admin/index.php?pesan=' . ($ok ? 'dihapus' : 'gagal'));
exit;
