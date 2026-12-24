<?php
$judulHalaman = 'Kandidat';
include_once 'header.php';
include_once 'koneksi.php';
$sql = "SELECT no_urut, nama_ketua, kelas_ketua, nama_wakil, kelas_wakil,visi,misi,foto FROM kandidat ORDER BY id ASC";
$result = $conn->query($sql);

$kandidatList = $result->fetch_all(MYSQLI_ASSOC);
$result->free();
$conn->close();
?>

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
            <!-- Satu kartu kandidat: kolom ikut diulang, bukan hanya isinya -->
            <div class="col-md-6 col-xl-4">
                <div class="panel p-3 h-100">
                    <div class="d-flex gap-3">
                        <!-- foto -->
                        <div class="avatar">
                            <?php if (!empty($kandidat['foto'])): ?>
                                <img src="fotokandidat/<?= htmlspecialchars($kandidat['foto']) ?>"
                                    alt="Foto <?= htmlspecialchars($kandidat['nama_ketua']) ?> dan <?= htmlspecialchars($kandidat['nama_wakil']) ?>">
                            <?php else: ?>
                                <i class="bi bi-person"></i>
                            <?php endif; ?>
                        </div>
                        <div>
                            <span class="cand-no mb-2"><?= $kandidat['no_urut']; ?></span>
                            <!-- nama_ketua & nama_wakil -->
                            <h2 class="h6 fw-bold mb-1"><?= $kandidat['nama_ketua']; ?> &amp; <?= $kandidat['nama_wakil']; ?></h2>
                            <!-- kelas_ketua & kelas_wakil -->
                            <div class="text-secondary small"><?= $kandidat['kelas_ketua']; ?> &amp; <?= $kandidat['kelas_wakil']; ?></div>
                        </div>
                    </div>
                    <!-- visi -->
                    <p class="small mt-3 mb-3"><strong>Visi:</strong><?= $kandidat['visi']; ?></p>
                    <p class="small mt-3 mb-3"><strong>Misi:</strong><?= $kandidat['misi']; ?></p>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil me-1"></i>Ubah</button>
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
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
            <form method="post" action="tambah-kandidat.php" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-4"><label class="form-label fw-semibold" for="noUrut">No. urut</label><input id="noUrut" name="no_urut" type="number" min="1" class="form-control"></div>
                        <div class="w-100"></div>
                        <div class="col-sm-7"><label class="form-label fw-semibold" for="namaKetua">Nama calon ketua</label><input id="namaKetua" name="nama_ketua" class="form-control" required></div>
                        <div class="col-sm-5"><label class="form-label fw-semibold" for="kelasKetua">Kelas ketua</label><select id="kelasKetua" name="kelas_ketua" class="form-select">
                                <option value="" selected disabled>Pilih kelas</option>
                                <option>X RPL 1</option>
                                <option>X RPL 2</option>
                                <option>X Akuntansi</option>
                                <option>XI TKR A</option>
                                <option>XI TKR B</option>
                                <option>XI Akuntansi</option>
                            </select></div>
                        <div class="col-sm-7"><label class="form-label fw-semibold" for="namaWakil">Nama calon wakil</label><input id="namaWakil" name="nama_wakil" class="form-control" required></div>
                        <div class="col-sm-5"><label class="form-label fw-semibold" for="kelasWakil">Kelas wakil</label><select id="kelasWakil" name="kelas_wakil" class="form-select">
                                <option value="" selected disabled>Pilih kelas</option>
                                <option>X RPL 1</option>
                                <option>X RPL 2</option>
                                <option>X Akuntansi</option>
                                <option>XI TKR A</option>
                                <option>XI TKR B</option>
                                <option>XI Akuntansi</option>
                            </select></div>
                        <div class="col-12"><label class="form-label fw-semibold" for="visi">Visi</label><textarea id="visi" name="visi" rows="3" class="form-control"></textarea></div>
                        <div class="col-12"><label class="form-label fw-semibold" for="misi">Misi</label><textarea id="misi" name="misi" rows="3" class="form-control"></textarea>
                            <div class="form-text">Tulis satu misi per baris.</div>
                        </div>
                        <div class="col-12"><label class="form-label fw-semibold" for="foto">Foto</label><input id="foto" name="foto" type="file" accept="image/*" class="form-control"></div>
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

<?php include_once 'footer.php'; ?>