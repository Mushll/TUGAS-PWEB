<?php
// Jalankan SEKALI untuk membuat akun admin pertama. Setelah admin ada, halaman ini terkunci.
include("config.php");

$pesan = "";
$sudah_ada = ambil_satu(q($db, "SELECT COUNT(*) AS n FROM users WHERE role = 'admin'"))['n'] > 0;

if (!$sudah_ada && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
        $pesan = "Isi nama, email yang valid, dan password minimal 6 karakter.";
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        q($db, "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'admin')", "sss", [$nama, $email, $hash]);
        $sudah_ada = true;
        $pesan = "Akun admin berhasil dibuat. Silakan login.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Admin | PPDB SMK Coding</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="halaman-tengah">
    <main class="kartu kartu-sempit">
        <h1>Buat Akun Admin</h1>
        <?php if ($pesan): ?><p class="notif"><?= e($pesan) ?></p><?php endif; ?>

        <?php if ($sudah_ada): ?>
            <p>Akun admin sudah tersedia.</p>
            <a class="tombol" href="login.php">Ke halaman login</a>
        <?php else: ?>
            <form method="POST">
                <label>Nama</label>
                <input type="text" name="nama" required>
                <label>Email</label>
                <input type="email" name="email" required>
                <label>Password (min. 6 karakter)</label>
                <input type="password" name="password" required>
                <button class="tombol" type="submit">Buat Admin</button>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>
