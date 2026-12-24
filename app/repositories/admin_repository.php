<?php

declare(strict_types=1);

function admin_find_by_username(mysqli $conn, string $username): ?array
{
    $stmt = $conn->prepare('SELECT id, username, nama, password_hash FROM admin WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc() ?: null;
    $stmt->close();

    return $admin;
}
