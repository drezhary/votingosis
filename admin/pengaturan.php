<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_admin();

$judulHalaman = 'Pengaturan';
require BASE_PATH . '/app/views/layouts/admin_header.php';
?>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="panel mb-3">
            <div class="panel-head">
                <h2>Pemilihan</h2>
            </div>
            <form class="p-3 p-lg-4" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="namaPemilihan">Nama pemilihan</label>
                    <input id="namaPemilihan" name="nama_pemilihan" class="form-control" value="Pemilihan Ketua OSIS 2026/2027">
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-sm-6"><label class="form-label fw-semibold" for="mulai">Mulai</label><input id="mulai" name="mulai" type="datetime-local" class="form-control"></div>
                    <div class="col-sm-6"><label class="form-label fw-semibold" for="selesai">Selesai</label><input id="selesai" name="selesai" type="datetime-local" class="form-control"></div>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" role="switch" id="bukaVoting" name="buka_voting" checked>
                    <label class="form-check-label" for="bukaVoting">Pemilihan dibuka</label>
                </div>
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" role="switch" id="tampilHasil" name="tampil_hasil">
                    <label class="form-check-label" for="tampilHasil">Tampilkan hasil ke siswa setelah pemilihan selesai</label>
                </div>
                <button type="submit" class="btn btn-primary">Simpan perubahan</button>
            </form>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-head">
                <h2>Akun admin</h2>
            </div>
            <form class="p-3 p-lg-4" method="post">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label fw-semibold" for="pwLama">Kata sandi lama</label><input id="pwLama" name="pw_lama" type="password" class="form-control" autocomplete="current-password"></div>
                <div class="mb-3"><label class="form-label fw-semibold" for="pwBaru">Kata sandi baru</label><input id="pwBaru" name="pw_baru" type="password" class="form-control" autocomplete="new-password"></div>
                <button type="submit" class="btn btn-outline-primary">Ubah kata sandi</button>
            </form>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/admin_footer.php'; ?>
