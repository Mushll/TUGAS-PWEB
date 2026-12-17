<?php
// Koneksi database, session, dan fungsi bantu aplikasi PPDB Online SMK Coding
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$server = "localhost";
$user = "root";
$password = "";
$nama_database = "ppdb_smk_coding2";

$db = mysqli_connect($server, $user, $password, $nama_database);

if (!$db) {
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}
mysqli_set_charset($db, "utf8mb4");
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$daftar_agama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Konghucu'];
$daftar_status = ['Menunggu', 'Diterima', 'Ditolak'];

/* ---------- Database ---------- */

// Jalankan prepared statement, kembalikan objek statement
function q($db, $sql, $types = '', $params = [])
{
    $stmt = mysqli_prepare($db, $sql);
    if ($types !== '') {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    return $stmt;
}

function ambil_semua($stmt)
{
    $hasil = mysqli_stmt_get_result($stmt);
    return $hasil ? mysqli_fetch_all($hasil, MYSQLI_ASSOC) : [];
}

function ambil_satu($stmt)
{
    $hasil = mysqli_stmt_get_result($stmt);
    return $hasil ? mysqli_fetch_assoc($hasil) : null;
}


/* ---------- Teks (tanpa ketergantungan ekstensi mbstring) ---------- */

function panjang($teks)
{
    return function_exists('mb_strlen') ? mb_strlen($teks) : strlen(preg_replace('/[\x80-\xBF]/', '', $teks));
}

function potong($teks, $maks)
{
    if (panjang($teks) <= $maks) {
        return $teks;
    }
    return function_exists('mb_substr') ? mb_substr($teks, 0, $maks) : implode('', array_slice(preg_split('//u', $teks, -1, PREG_SPLIT_NO_EMPTY), 0, $maks));
}

function ringkas($teks, $maks)
{
    return panjang($teks) > $maks ? rtrim(potong($teks, $maks)) . '...' : $teks;
}

/* ---------- Tampilan ---------- */

function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function tanggal_id($waktu, $dengan_jam = false)
{
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($waktu);
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t)
        . ($dengan_jam ? ', ' . date('H:i', $t) : '');
}

function badge($status)
{
    return '<span class="badge badge-' . strtolower($status) . '">' . e($status) . '</span>';
}

// Catatan otomatis berdasarkan status pendaftaran
function catatan_otomatis($status, $jurusan = '')
{
    switch ($status) {
        case 'Diterima':
            return "Selamat! Anda dinyatakan DITERIMA di program keahlian $jurusan. Silakan menunggu informasi daftar ulang dari sekolah.";
        case 'Ditolak':
            return "Mohon maaf, pendaftaran Anda belum dapat kami terima pada seleksi kali ini. Terima kasih telah mendaftar di SMK Coding.";
        default:
            return "Pendaftaran Anda telah kami terima dan sedang menunggu verifikasi panitia.";
    }
}

function render_navbar($aktif = '', $base = '')
{
    $menu = [
        'beranda'   => ['index.php', 'Beranda'],
        'jurusan'   => ['jurusan.php', 'Program Keahlian'],
        'kontak'    => ['kontak.php', 'Kontak'],
        'pendaftar' => ['list-siswa.php', 'Pendaftar'],
    ];
    $html = '<header class="navbar"><a class="logo" href="' . $base . 'index.php">PPDB <span>SMK Coding</span></a><nav>';
    foreach ($menu as $kunci => $item) {
        $kelas = ($kunci === $aktif) ? ' class="aktif"' : '';
        $html .= '<a' . $kelas . ' href="' . $base . $item[0] . '">' . $item[1] . '</a>';
    }
    if (is_admin()) {
        $html .= '<a class="tombol-kecil" href="' . $base . 'admin/index.php">Dashboard Admin</a>';
        $html .= '<a href="' . $base . 'logout.php">Logout</a>';
    } elseif (is_siswa()) {
        $html .= '<a class="tombol-kecil" href="' . $base . 'siswa/index.php">Dashboard Siswa</a>';
        $html .= '<a href="' . $base . 'logout.php">Logout</a>';
    } else {
        $html .= '<a href="' . $base . 'login.php">Masuk</a>';
        $html .= '<a class="tombol-kecil" href="' . $base . 'registrasi.php">Daftar Akun</a>';
    }
    return $html . '</nav></header>';
}

/* ---------- Autentikasi ---------- */

function is_admin()
{
    return isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin';
}

function is_siswa()
{
    return isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'siswa';
}

// Batasi halaman hanya untuk role tertentu
function wajib_role($role, $tujuan)
{
    if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== $role) {
        header("Location: $tujuan");
        exit;
    }
}

/* ---------- Validasi biodata (dipakai siswa & admin) ---------- */

function ambil_biodata($sumber)
{
    return [
        'nama_lengkap'  => trim($sumber['nama_lengkap'] ?? ''),
        'no_hp'         => trim($sumber['no_hp'] ?? ''),
        'alamat'        => trim($sumber['alamat'] ?? ''),
        'jenis_kelamin' => $sumber['jenis_kelamin'] ?? '',
        'agama'         => $sumber['agama'] ?? '',
        'sekolah_asal'  => trim($sumber['sekolah_asal'] ?? ''),
        'id_jurusan'    => (int) ($sumber['id_jurusan'] ?? 0),
    ];
}

function cek_biodata($data, $db)
{
    global $daftar_agama;
    $error = [];
    if ($data['nama_lengkap'] === '' || panjang($data['nama_lengkap']) > 64) {
        $error[] = "Nama lengkap wajib diisi (maksimal 64 karakter).";
    }
    if (!preg_match('/^[0-9+\-\s]{8,20}$/', $data['no_hp'])) {
        $error[] = "Nomor HP tidak valid (8-20 digit, hanya angka, +, atau -).";
    }
    if ($data['alamat'] === '' || panjang($data['alamat']) > 255) {
        $error[] = "Alamat wajib diisi (maksimal 255 karakter).";
    }
    if (!in_array($data['jenis_kelamin'], ['Laki-laki', 'Perempuan'], true)) {
        $error[] = "Pilih jenis kelamin.";
    }
    if (!in_array($data['agama'], $daftar_agama, true)) {
        $error[] = "Pilih agama.";
    }
    if ($data['sekolah_asal'] === '' || panjang($data['sekolah_asal']) > 64) {
        $error[] = "Sekolah asal wajib diisi (maksimal 64 karakter).";
    }
    $ada = ambil_satu(q($db, "SELECT id FROM jurusan WHERE id = ?", "i", [$data['id_jurusan']]));
    if (!$ada) {
        $error[] = "Pilih program keahlian.";
    }
    return $error;
}
