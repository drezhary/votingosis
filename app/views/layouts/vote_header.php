<?php
$judulHalaman = $judulHalaman ?? app_name();
$pemilih = $pemilih ?? null;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judulHalaman) ?> - <?= e(app_name()) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset_url('css/app.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/vote.css')) ?>">
</head>

<body class="d-flex flex-column min-vh-100">

    <header class="vote-top">
        <div class="vote-wrap d-flex align-items-center gap-3 px-3 py-3">
            <strong class="fs-6"><?= e(app_name()) ?></strong>
            <?php if ($pemilih): ?>
                <div class="ms-auto d-flex align-items-center gap-2">
                    <span class="d-none d-sm-inline"><?= e($pemilih['nama']) ?></span>
                    <span class="role-chip"><?= e($pemilih['jenis']) ?></span>
                </div>
            <?php endif; ?>
        </div>
    </header>
