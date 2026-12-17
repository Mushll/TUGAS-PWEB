<?php
include("../config.php");
wajib_role('admin', '../login.php');

// Hanya lewat POST supaya data tidak terhapus hanya karena sebuah link dibuka
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    die("Akses dilarang...");
}

$id = (int) $_POST['id'];

try {
    mysqli_begin_transaction($db);
    $p = ambil_satu(q($db, "SELECT id_siswa FROM pendaftaran WHERE id = ? FOR UPDATE", "i", [$id]));
    if ($p) {
        // Menghapus siswa otomatis menghapus pendaftaran dan riwayat statusnya (ON DELETE CASCADE).
        // Akun login siswa tetap ada sehingga siswa dapat mendaftar ulang.
        q($db, "DELETE FROM siswa WHERE id = ?", "i", [$p['id_siswa']]);
    }
    mysqli_commit($db);
    header('Location: index.php?pesan=' . ($p ? 'dihapus' : 'gagal'));
} catch (Throwable $ex) {
    mysqli_rollback($db);
    header('Location: index.php?pesan=gagal');
}
exit;
