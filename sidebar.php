<?php
// Daftar menu cukup diubah di sini; sidebar desktop dan mobile ikut berubah.
$menu = [
    'index.php'      => ['Beranda',     'bi-house-door'],
    'kandidat.php'   => ['Kandidat',    'bi-person-badge'],
    'pemilih.php'    => ['Pemilih',     'bi-people'],
    'pengaturan.php' => ['Pengaturan',  'bi-gear'],
];
$halamanAktif = basename($_SERVER['PHP_SELF']);
?>

<!-- Sidebar desktop -->
<aside class="sidebar d-none d-lg-flex" aria-label="Menu utama">
    <div class="brand">
        <strong>Pemilihan Ketua OSIS</strong>
        <small>Panel Panitia</small>
    </div>
    <nav class="nav flex-column mt-3">
        <?php foreach ($menu as $file => [$label, $ikon]): ?>
            <a class="nav-link <?= $halamanAktif === $file ? 'active' : '' ?>" href="<?= $file ?>"
                <?= $halamanAktif === $file ? 'aria-current="page"' : '' ?>>
                <i class="bi <?= $ikon ?>"></i> <?= $label ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="foot">
        <div class="fw-semibold text-white">Admin Panitia</div>
        <a href="logout.php" class="text-decoration-none" style="color:#9fbab7"><i class="bi bi-box-arrow-left"></i> Keluar</a>
    </div>
</aside>

<!-- Sidebar mobile -->
<div class="offcanvas offcanvas-start sidebar" tabindex="-1" id="menuMobile" aria-label="Menu utama">
    <div class="brand d-flex justify-content-between align-items-start">
        <div><strong>Pemilihan Ketua OSIS</strong><small>Panel Panitia</small></div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
    </div>
    <nav class="nav flex-column mt-3">
        <?php foreach ($menu as $file => [$label, $ikon]): ?>
            <a class="nav-link <?= $halamanAktif === $file ? 'active' : '' ?>" href="<?= $file ?>">
                <i class="bi <?= $ikon ?>"></i> <?= $label ?>
            </a>
        <?php endforeach; ?>
    </nav>
</div>