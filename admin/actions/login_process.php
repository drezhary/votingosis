<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';
require_once BASE_PATH . '/app/repositories/admin_repository.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/login.php');
}

csrf_verify('admin/login.php');

$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    flash_set('error', 'Username dan kata sandi wajib diisi.');
    redirect('admin/login.php');
}

$admin = admin_find_by_username($conn, $username);

if ($admin && password_verify($password, $admin['password_hash'])) {
    admin_login($admin);
    redirect('admin/index.php');
}

flash_set('error', 'Username atau kata sandi salah.');
redirect('admin/login.php');
