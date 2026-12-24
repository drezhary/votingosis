<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

$judulHalaman = 'Masuk';
$error = flash_get('error');
require BASE_PATH . '/app/views/layouts/vote_header.php';
?>

<main class="flex-grow-1 d-grid place-items-center p-3" style="place-items:center">
    <div class="login-card panel p-4 p-sm-5 my-4">
        <h1 class="h4 fw-bold mb-1">Masuk untuk memilih</h1>
        <p class="text-secondary mb-4">Berlaku untuk siswa, guru, dan pegawai. Gunakan nomor induk dan token dari panitia.</p>

        <?php if ($error): ?>
            <div class="alert alert-danger d-flex gap-2 align-items-start" role="alert">
                <i class="bi bi-exclamation-circle mt-1"></i>
                <div><?= e($error) ?></div>
            </div>
        <?php endif; ?>

        <form method="post" autocomplete="off">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label fw-semibold" for="idPemilih">NIS / NIP / ID Pegawai</label>
                <input id="idPemilih" name="id_pemilih" class="form-control form-control-lg" inputmode="numeric" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold" for="token">Token</label>
                <input id="token" name="token" class="form-control form-control-lg token-input" maxlength="8" required>
                <div class="form-text">Setiap token hanya bisa dipakai satu kali.</div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100">Masuk</button>
        </form>
    </div>
</main>

<?php require BASE_PATH . '/app/views/layouts/vote_footer.php'; ?>