<?php
$menu = [
    'admin/index.php'      => ['Beranda',    'bi-house-door'],
    'admin/kandidat.php'   => ['Kandidat',   'bi-person-badge'],
    'admin/pemilih.php'    => ['Pemilih',    'bi-people'],
    'admin/pengaturan.php' => ['Pengaturan', 'bi-gear'],
];
$halamanAktif = basename($_SERVER['PHP_SELF'] ?? '');
$adminAktif = current_admin();
$namaAdmin = $adminAktif['nama'] ?? 'Admin Panitia';
?>

<!-- Sidebar desktop -->
<aside class="sidebar d-none d-lg-flex" aria-label="Menu utama">
    <div class="brand">
        <strong><?= e(app_name()) ?></strong>
        <small>Panel Panitia</small>
    </div>
    <nav class="nav flex-column mt-3">
        <?php foreach ($menu as $path => [$label, $ikon]): ?>
            <?php $isActive = $halamanAktif === basename($path); ?>
            <a class="nav-link <?= $isActive ? 'active' : '' ?>" href="<?= e(base_url($path)) ?>"
                <?= $isActive ? 'aria-current="page"' : '' ?>>
                <i class="bi <?= e($ikon) ?>"></i> <?= e($label) ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="foot">
        <div class="fw-semibold text-white"><?= e($namaAdmin) ?></div>
        <a href="<?= e(base_url('admin/logout.php')) ?>" class="text-decoration-none" style="color:#9fbab7"><i class="bi bi-box-arrow-left"></i> Keluar</a>
    </div>
</aside>

<!-- Sidebar mobile -->
<div class="offcanvas offcanvas-start sidebar" tabindex="-1" id="menuMobile" aria-label="Menu utama">
    <div class="brand d-flex justify-content-between align-items-start">
        <div><strong><?= e(app_name()) ?></strong><small>Panel Panitia</small></div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
    </div>
    <nav class="nav flex-column mt-3">
        <?php foreach ($menu as $path => [$label, $ikon]): ?>
            <?php $isActive = $halamanAktif === basename($path); ?>
            <a class="nav-link <?= $isActive ? 'active' : '' ?>" href="<?= e(base_url($path)) ?>">
                <i class="bi <?= e($ikon) ?>"></i> <?= e($label) ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="foot">
        <div class="fw-semibold text-white"><?= e($namaAdmin) ?></div>
        <a href="<?= e(base_url('admin/logout.php')) ?>" class="text-decoration-none" style="color:#9fbab7"><i class="bi bi-box-arrow-left"></i> Keluar</a>
    </div>
</div>
