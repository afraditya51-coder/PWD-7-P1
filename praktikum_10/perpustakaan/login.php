<?php
require_once __DIR__ . "/controller/auth.php";
require_once __DIR__ . "/controller/user.php";
redirectIfLoggedIn('index.php');

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $user = (new User())->findByUsername($username);

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true); // cegah session fixation
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['last_activity'] = time();
        header("Location: index.php");
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Perpustakaan</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container kartu auth">
  <h1>Login</h1>
  <?php if ($error): ?><p class="pesan error"><?= e($error) ?></p><?php endif; ?>
  <?php if (isset($_GET['registered'])): ?><p class="pesan">Registrasi berhasil. Silakan login.</p><?php endif; ?>
  <?php if (isset($_GET['expired'])): ?><p class="pesan error">Sesi berakhir karena tidak aktif. Silakan login lagi.</p><?php endif; ?>
  <?php if (isset($_GET['logout'])): ?><p class="pesan">Kamu sudah logout.</p><?php endif; ?>
  <form method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="<?= e($username) ?>" required autofocus>
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>
    <button type="submit" class="tombol utama">Login</button>
  </form>
  <p class="auth-link">Belum punya akun? <a href="register.php">Daftar</a></p>
</div>
</body>
</html>
