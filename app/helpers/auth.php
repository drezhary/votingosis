<?php

declare(strict_types=1);

function current_admin(): ?array
{
    $admin = $_SESSION['admin'] ?? null;
    return is_array($admin) && isset($admin['id']) ? $admin : null;
}

function is_admin_logged_in(): bool
{
    return current_admin() !== null;
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        flash_set('error', 'Silakan masuk terlebih dahulu.');
        redirect('admin/login.php');
    }
}

function admin_login(array $admin): void
{
    session_regenerate_id(true);
    $_SESSION['admin'] = [
        'id'       => (int) $admin['id'],
        'username' => (string) $admin['username'],
        'nama'     => (string) ($admin['nama'] ?? $admin['username']),
    ];
}

function admin_logout(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            (bool) $params['secure'],
            (bool) $params['httponly']
        );
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}
