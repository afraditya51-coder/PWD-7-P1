<?php
require_once __DIR__ . "/controller/auth.php";
require_once __DIR__ . "/controller/user.php";
redirectIfLoggedIn('index.php');

$error = '';
$name = $username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $user = new User();

    if ($name === '' || mb_strlen($name) > 100) {
        $error = 'Nama wajib diisi (maksimal 100 karakter).';
    } elseif (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
        $error = 'Username 3-30 karakter, hanya huruf, angka, dan underscore.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak sama.';
    } elseif ($user->findByUsername($username)) {
        $error = 'Username sudah dipakai.';
    } else {
        $user->create($name, $username, $password);
        header("Location: login.php?registered=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - Perpustakaan</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container kartu auth">
  <h1>Daftar Akun</h1>
  <?php if ($error): ?><p class="pesan error"><?= e($error) ?></p><?php endif; ?>
  <form method="post">
    <label for="name">Nama Lengkap</label>
    <input type="text" id="name" name="name" value="<?= e($name) ?>" required autofocus>
    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="<?= e($username) ?>" required>
    <label for="password">Password</label>
    <input type="password" id="password" name="password" minlength="6" required>
    <label for="confirm">Konfirmasi Password</label>
    <input type="password" id="confirm" name="confirm" minlength="6" required>
    <button type="submit" class="tombol utama">Daftar</button>
  </form>
  <p class="auth-link">Sudah punya akun? <a href="login.php">Login</a></p>
</div>
</body>
</html>
