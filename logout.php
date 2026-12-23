<?php
// 1. Mulai sesi agar PHP tahu sesi mana yang akan dihapus
session_start();

// 2. Kosongkan semua variabel di dalam $_SESSION
$_SESSION = [];

// 3. Hapus cookie session di browser (jika aktif)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// 4. Hancurkan sesi di server
session_destroy();

// 5. Arahkan kembali ke halaman login
header('Location: login.php');
exit;
