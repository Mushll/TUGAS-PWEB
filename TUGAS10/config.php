<?php
// Konfigurasi koneksi database + fungsi bantu
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$server = "localhost";
$user = "root";
$password = "";
$nama_database = "ppdb_smk_coding";

$db = mysqli_connect($server, $user, $password, $nama_database);
if (!$db) {
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}
mysqli_set_charset($db, "utf8mb4");

$daftar_agama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Konghucu'];

// Escape output supaya aman dari XSS
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function is_admin()
{
    return isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin';
}

// Hentikan akses jika bukan admin
function wajib_admin($tujuan = 'login.php')
{
    if (!is_admin()) {
        header("Location: $tujuan");
        exit;
    }
}
