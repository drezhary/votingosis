<?php
$judulHalaman = 'Kandidat';
include_once 'header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <p class="mb-0 text-secondary">Kelola pasangan calon yang tampil di surat suara.</p>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalKandidat"><i class="bi bi-plus-lg me-1"></i>Tambah kandidat</button>
</div>

<div class="row g-3">
    <div class="col-md-6 col-xl-4">
        <div class="panel p-3 h-100">
            <div class="d-flex gap-3">
                <div class="avatar"><i class="bi bi-person"></i></div>
                <div><span class="cand-no mb-2">1</span>
                    <h2 class="h6 fw-bold mb-1">Dimas Aditya &amp; Putri Maharani</h2>
                    <div class="text-secondary small">X RPL 1 &amp; X Akuntansi</div>
                </div>
            </div>
            <p class="small mt-3 mb-3"><strong>Visi:</strong> OSIS yang terbuka dan aktif di setiap jurusan.</p>
            <div class="d-flex gap-2"><button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil me-1"></i>Ubah</button><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-4">
        <div class="panel p-3 h-100">
            <div class="d-flex gap-3">
                <div class="avatar"><i class="bi bi-person"></i></div>
                <div><span class="cand-no mb-2">2</span>
                    <h2 class="h6 fw-bold mb-1">Raka Pratama &amp; Salsabila Nur</h2>
                    <div class="text-secondary small">X TKR A &amp; X RPL 2</div>
                </div>
            </div>
            <p class="small mt-3 mb-3"><strong>Visi:</strong> Kegiatan siswa yang berprestasi dan menyenangkan.</p>
            <div class="d-flex gap-2"><button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil me-1"></i>Ubah</button><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-4">
        <div class="panel p-3 h-100">
            <div class="d-flex gap-3">
                <div class="avatar"><i class="bi bi-person"></i></div>
                <div><span class="cand-no mb-2">3</span>
                    <h2 class="h6 fw-bold mb-1">Fajar Ramadhan &amp; Nabila Azzahra</h2>
                    <div class="text-secondary small">XI TKR B &amp; XI Akuntansi</div>
                </div>
            </div>
            <p class="small mt-3 mb-3"><strong>Visi:</strong> Wadah aspirasi siswa yang didengar dan ditindaklanjuti.</p>
            <div class="d-flex gap-2"><button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil me-1"></i>Ubah</button><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button></div>
        </div>
    </div>
</div>

<!-- Modal tambah kandidat -->
<div class="modal fade" id="modalKandidat" tabindex="-1" aria-labelledby="judulModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5 fw-bold" id="judulModal">Tambah kandidat</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-4"><label class="form-label fw-semibold" for="noUrut">No. urut</label><input id="noUrut" name="no_urut" type="number" min="1" class="form-control"></div>
                        <div class="col-8"><label class="form-label fw-semibold" for="namaKetua">Nama calon ketua</label><input id="namaKetua" name="nama_ketua" class="form-control"></div>
                        <div class="col-12"><label class="form-label fw-semibold" for="namaWakil">Nama calon wakil</label><input id="namaWakil" name="nama_wakil" class="form-control"></div>
                        <div class="col-12"><label class="form-label fw-semibold" for="visi">Visi</label><textarea id="visi" name="visi" rows="3" class="form-control"></textarea></div>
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