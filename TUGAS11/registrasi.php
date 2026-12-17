<?php
include("config.php");

if (is_admin() || is_siswa()) {
    header('Location: ' . (is_admin() ? 'admin/index.php' : 'siswa/index.php'));
    exit;
}

$error = [];
$nama = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nama === '' || panjang($nama) > 64) {
        $error[] = "Nama wajib diisi (maksimal 64 karakter).";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || panjang($email) > 100) {
        $error[] = "Format email tidak valid.";
    }
    if (strlen($pass) < 6) {
        $error[] = "Password minimal 6 karakter.";
    }
    if ($pass !== $konfirmasi) {
        $error[] = "Konfirmasi password tidak sama.";
    }
    if (!$error && ambil_satu(q($db, "SELECT id FROM users WHERE email = ?", "s", [$email]))) {
        $error[] = "Email sudah terdaftar, silakan login.";
    }

    if (!$error) {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        q($db, "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'siswa')", "sss", [$nama, $email, $hash]);
        header('Location: login.php?registrasi=sukses');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Akun | PPDB SMK Coding</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?= render_navbar() ?>

    <main class="kartu kartu-sempit tengah">
        <h1>Buat Akun Siswa</h1>
        <p class="redup">Akun dipakai untuk mendaftar dan memantau status seleksi.</p>

        <?php foreach ($error as $pesan): ?>
            <p class="notif notif-err"><?= e($pesan) ?></p>
        <?php endforeach; ?>

        <form method="POST">
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" maxlength="64" value="<?= e($nama) ?>" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="100" value="<?= e($email) ?>" required>

            <label for="password">Password (min. 6 karakter)</label>
            <input type="password" id="password" name="password" required>

            <label for="konfirmasi">Konfirmasi Password</label>
            <input type="password" id="konfirmasi" name="konfirmasi" required>

            <button class="tombol tombol-penuh" type="submit">Buat Akun</button>
        </form>
        <p class="redup">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
    </main>

    <script src="assets/js/app.js"></script>
</body>
</html>
