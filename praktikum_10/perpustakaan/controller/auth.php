<?php
// Memulai session dengan cookie yang lebih aman
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

const BATAS_IDLE = 1800; // session berakhir setelah 30 menit tidak aktif

function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function isLoggedIn()
{
    return !empty($_SESSION['user_id']);
}

// Halaman yang wajib login: lempar ke halaman login jika belum login / session habis
function requireLogin($loginUrl)
{
    if (isLoggedIn() && time() - ($_SESSION['last_activity'] ?? 0) > BATAS_IDLE) {
        $_SESSION = [];
        header("Location: $loginUrl?expired=1");
        exit;
    }
    if (!isLoggedIn()) {
        header("Location: $loginUrl");
        exit;
    }
    $_SESSION['last_activity'] = time();
}

// Halaman login/register: tidak perlu dibuka jika sudah login
function redirectIfLoggedIn($url)
{
    if (isLoggedIn()) {
        header("Location: $url");
        exit;
    }
}
