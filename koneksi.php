<?php
$conn = mysqli_connect('127.0.0.1', 'dicky', 'D1ckyR3zh4ry', 'osis_vote', 3306);

if (!$conn) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
