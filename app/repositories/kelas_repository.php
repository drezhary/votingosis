<?php

declare(strict_types=1);

function kelas_all(mysqli $conn): array
{
    $result = $conn->query('SELECT id, nama FROM kelas ORDER BY nama ASC');
    $rows = $result->fetch_all(MYSQLI_ASSOC);
    $result->free();

    return $rows;
}
