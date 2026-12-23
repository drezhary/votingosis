<?php
// Variabel yang diisi dari halaman:
//   $judulHalaman  : judul tab
//   $pemilih       : (opsional) ['nama' => ..., 'jenis' => 'Siswa|Guru|Pegawai'] -> tampil di topbar
$judulHalaman = $judulHalaman ?? 'Pemilihan Ketua OSIS';
$pemilih = $pemilih ?? null;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($judulHalaman) ?> - Pemilihan Ketua OSIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="vote.css">
</head>

<body class="d-flex flex-column min-vh-100">

    <header class="vote-top">
        <div class="vote-wrap d-flex align-items-center gap-3 px-3 py-3">
            <strong class="fs-6">Pemilihan Ketua OSIS</strong>
            <?php if ($pemilih): ?>
                <div class="ms-auto d-flex align-items-center gap-2">
                    <span class="d-none d-sm-inline"><?= htmlspecialchars($pemilih['nama']) ?></span>
                    <span class="role-chip"><?= htmlspecialchars($pemilih['jenis']) ?></span>
                </div>
            <?php endif; ?>
        </div>
    </header>