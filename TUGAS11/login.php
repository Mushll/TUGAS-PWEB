<?php
include("config.php");

function arah_dashboard($role)
{
    return $role === 'admin' ? 'admin/index.php' : 'siswa/index.php';
}

if (isset($_SESSION['user_id'])) {
    header('Location: ' . arah_dashboard($_SESSION['role']));
    exit;
}

$error = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    $user = ambil_satu(q($db, "SELECT id, nama, password, role FROM users WHERE email = ? LIMIT 1", "s", [$email]));

    if ($user && password_verify($pass, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        header('Location: ' . arah_dashboard($user['role']));
        exit;
    }
    $error = "Email atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | PPDB SMK Coding</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?= render_navbar() ?>

    <main class="kartu kartu-sempit tengah">
        <h1>Masuk</h1>
        <p class="redup">Untuk siswa dan admin PPDB SMK Coding.</p>

        <?php if (($_GET['registrasi'] ?? '') === 'sukses'): ?>
            <p class="notif notif-ok">Akun berhasil dibuat. Silakan masuk.</p>
        <?php endif; ?>
        <?php if ($error): ?>
            <p class="notif notif-err"><?= e($error) ?></p>
        <?php endif; ?>

        <form method="POST">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <button type="button" class="link-kecil" data-toggle-password="password">Tampilkan</button>

            <button class="tombol tombol-penuh" type="submit">Masuk</button>
        </form>
        <p class="redup">Belum punya akun? <a href="registrasi.php">Daftar akun</a></p>
    </main>

    <script src="assets/js/app.js"></script>
</body>
</html>
