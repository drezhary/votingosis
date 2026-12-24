<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_admin();

require_once BASE_PATH . '/app/repositories/kandidat_repository.php';
require_once BASE_PATH . '/app/repositories/kelas_repository.php';

$kandidatList = kandidat_all($conn);
$kelasList = kelas_all($conn);
$success = flash_get('success');
$error = flash_get('error');

$judulHalaman = 'Kandidat';
require BASE_PATH . '/app/views/layouts/admin_header.php';
?>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex gap-2 align-items-center" role="alert">
        <i class="bi bi-check-circle"></i>
        <div><?= e($success) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show d-flex gap-2 align-items-center" role="alert">
        <i class="bi bi-exclamation-circle"></i>
        <div><?= e($error) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <p class="mb-0 text-secondary">Kelola pasangan calon yang tampil di surat suara.</p>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalKandidat"><i class="bi bi-plus-lg me-1"></i>Tambah kandidat</button>
</div>

<div class="row g-3">
    <?php if (empty($kandidatList)): ?>
        <div class="col-12">
            <div class="panel p-4 text-center text-secondary">
                Belum ada kandidat. Klik "Tambah kandidat" untuk memulai.
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($kandidatList as $kandidat): ?>
            <div class="col-md-6 col-xl-4">
                <div class="panel p-3 h-100">
                    <div class="d-flex gap-3">
                        <div class="avatar">
                            <?php if (!empty($kandidat['foto'])): ?>
                                <img src="<?= e(upload_url('kandidat/' . $kandidat['foto'])) ?>"
                                    alt="Foto <?= e($kandidat['nama_ketua']) ?> dan <?= e($kandidat['nama_wakil']) ?>">
                            <?php else: ?>
                                <i class="bi bi-person" aria-hidden="true"></i>
                            <?php endif; ?>
                        </div>
                        <div>
                            <span class="cand-no mb-2"><?= e($kandidat['no_urut']) ?></span>
                            <h2 class="h6 fw-bold mb-1"><?= e($kandidat['nama_ketua']) ?> &amp; <?= e($kandidat['nama_wakil']) ?></h2>
                            <div class="text-secondary small"><?= e($kandidat['kelas_ketua']) ?> &amp; <?= e($kandidat['kelas_wakil']) ?></div>
                        </div>
                    </div>
                    <p class="small mt-3 mb-2"><strong>Visi:</strong> <?= e($kandidat['visi']) ?></p>
                    <p class="small mb-3"><strong>Misi:</strong> <?= nl2br(e($kandidat['misi'])) ?></p>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-primary" type="button"><i class="bi bi-pencil me-1"></i>Ubah</button>
                        <button class="btn btn-sm btn-outline-danger" type="button"><i class="bi bi-trash me-1"></i>Hapus</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Modal tambah kandidat -->
<div class="modal fade" id="modalKandidat" tabindex="-1" aria-labelledby="judulModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5 fw-bold" id="judulModal">Tambah kandidat</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="post" action="<?= e(base_url('admin/actions/kandidat_store.php')) ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-4">
                            <label class="form-label fw-semibold" for="noUrut">No. urut</label>
                            <input id="noUrut" name="no_urut" type="number" min="1" class="form-control" required>
                        </div>
                        <div class="w-100"></div>
                        <div class="col-sm-7">
                            <label class="form-label fw-semibold" for="namaKetua">Nama calon ketua</label>
                            <input id="namaKetua" name="nama_ketua" class="form-control" required>
                        </div>
                        <div class="col-sm-5">
                            <label class="form-label fw-semibold" for="kelasKetua">Kelas ketua</label>
                            <select id="kelasKetua" name="kelas_ketua" class="form-select">
                                <option value="" selected disabled>Pilih kelas</option>
                                <?php foreach ($kelasList as $kelas): ?>
                                    <option value="<?= e($kelas['nama']) ?>"><?= e($kelas['nama']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-7">
                            <label class="form-label fw-semibold" for="namaWakil">Nama calon wakil</label>
                            <input id="namaWakil" name="nama_wakil" class="form-control" required>
                        </div>
                        <div class="col-sm-5">
                            <label class="form-label fw-semibold" for="kelasWakil">Kelas wakil</label>
                            <select id="kelasWakil" name="kelas_wakil" class="form-select">
                                <option value="" selected disabled>Pilih kelas</option>
                                <?php foreach ($kelasList as $kelas): ?>
                                    <option value="<?= e($kelas['nama']) ?>"><?= e($kelas['nama']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="visi">Visi</label>
                            <textarea id="visi" name="visi" rows="3" class="form-control"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="misi">Misi</label>
                            <textarea id="misi" name="misi" rows="3" class="form-control"></textarea>
                            <div class="form-text">Tulis satu misi per baris.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="foto">Foto (opsional)</label>
                            <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control">
                            <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan kandidat</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/admin_footer.php'; ?>
