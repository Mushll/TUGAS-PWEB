<?php
include("config.php");

if (is_admin()) {
    header('Location: admin/index.php');
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    $stmt = mysqli_prepare($db, "SELECT id, nama, password, role FROM users WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($pass, $user['password']) && $user['role'] === 'admin') {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        header('Location: admin/index.php');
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
    <title>Login Admin | PPDB SMK Coding</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="halaman-tengah">
    <main class="kartu kartu-sempit">
        <h1>Login Admin</h1>
        <p class="redup">Masuk untuk mengelola data pendaftar.</p>
        <?php if ($error): ?><p class="notif notif-err"><?= e($error) ?></p><?php endif; ?>
        <form method="POST">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <button class="tombol" type="submit">Masuk</button>
        </form>
        <p class="redup"><a href="index.php">&larr; Kembali ke beranda</a></p>
    </main>
</body>
</html>
