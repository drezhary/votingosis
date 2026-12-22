<?php
// Set $judulHalaman di tiap halaman sebelum meng-include file ini.
$judulHalaman = $judulHalaman ?? 'Dashboard';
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
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include_once 'sidebar.php'; ?>

    <div class="main">
        <header class="topbar d-flex align-items-center gap-3 px-3 px-lg-4 py-3">
            <button class="btn btn-outline-primary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#menuMobile" aria-label="Buka menu"><i class="bi bi-list"></i></button>
            <h1 class="h5 fw-bold mb-0"><?= htmlspecialchars($judulHalaman) ?></h1>
            <span class="ms-auto badge text-bg-warning fw-semibold"><i class="bi bi-circle-fill me-1" style="font-size:.5rem"></i>Pemilihan dibuka</span>
        </header>

        <main class="p-3 p-lg-4">