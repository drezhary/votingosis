<?php

declare(strict_types=1);

function kandidat_all(mysqli $conn): array
{
    $sql = 'SELECT id, no_urut, nama_ketua, kelas_ketua, nama_wakil, kelas_wakil, visi, misi, foto
            FROM kandidat
            ORDER BY no_urut ASC, id ASC';
    $result = $conn->query($sql);
    $rows = $result->fetch_all(MYSQLI_ASSOC);
    $result->free();

    return $rows;
}

/**
 * @param array{
 *   no_urut: int,
 *   nama_ketua: string,
 *   kelas_ketua: ?string,
 *   nama_wakil: string,
 *   kelas_wakil: ?string,
 *   visi: ?string,
 *   misi: ?string,
 *   foto: ?string
 * } $data
 */
function kandidat_create(mysqli $conn, array $data): int
{
    $sql = 'INSERT INTO kandidat (
                no_urut, nama_ketua, kelas_ketua, nama_wakil, kelas_wakil, visi, misi, foto
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        'isssssss',
        $data['no_urut'],
        $data['nama_ketua'],
        $data['kelas_ketua'],
        $data['nama_wakil'],
        $data['kelas_wakil'],
        $data['visi'],
        $data['misi'],
        $data['foto']
    );
    $stmt->execute();
    $insertId = (int) $stmt->insert_id;
    $stmt->close();

    return $insertId;
}
