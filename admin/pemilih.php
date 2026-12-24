<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_admin();

$judulHalaman = 'Pemilih';
require BASE_PATH . '/app/views/layouts/admin_header.php';
?>

<div class="panel">
    <div class="panel-head">
        <h2>Daftar pemilih</h2>
        <div class="d-flex gap-2 flex-wrap">
            <input type="search" id="cariPemilih" class="form-control" placeholder="Cari nama atau NIS" aria-label="Cari pemilih" style="min-width:220px">
            <select id="filterStatus" class="form-select w-auto" aria-label="Filter status">
                <option value="">Semua status</option>
                <option value="Sudah memilih">Sudah memilih</option>
                <option value="Belum memilih">Belum memilih</option>
            </select>
            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalImpor"><i class="bi bi-upload me-1"></i>Impor</button>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPemilih"><i class="bi bi-plus-lg me-1"></i>Tambah pemilih</button>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0" id="tabelPemilih">
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>2425001</td>
                    <td>Ahmad Fauzi</td>
                    <td>X RPL 1</td>
                    <td><span class="badge text-bg-success">Sudah memilih</span></td>
                    <td class="text-end"><button class="btn btn-sm btn-outline-secondary">Reset token</button></td>
                </tr>
                <tr>
                    <td>2425002</td>
                    <td>Siti Aisyah</td>
                    <td>XI TKR A</td>
                    <td><span class="badge text-bg-success">Sudah memilih</span></td>
                    <td class="text-end"><button class="btn btn-sm btn-outline-secondary">Reset token</button></td>
                </tr>
                <tr>
                    <td>2425003</td>
                    <td>Budi Santoso</td>
                    <td>X Akuntansi</td>
                    <td><span class="badge text-bg-success">Sudah memilih</span></td>
                    <td class="text-end"><button class="btn btn-sm btn-outline-secondary">Reset token</button></td>
                </tr>
                <tr>
                    <td>2425004</td>
                    <td>Dewi Lestari</td>
                    <td>X RPL 2</td>
                    <td><span class="badge text-bg-secondary">Belum memilih</span></td>
                    <td class="text-end"><button class="btn btn-sm btn-outline-secondary">Reset token</button></td>
                </tr>
                <tr>
                    <td>2425005</td>
                    <td>Rina Wulandari</td>
                    <td>XI TKR B</td>
                    <td><span class="badge text-bg-success">Sudah memilih</span></td>
                    <td class="text-end"><button class="btn btn-sm btn-outline-secondary">Reset token</button></td>
                </tr>
                <tr>
                    <td>2425006</td>
                    <td>Yoga Permana</td>
                    <td>XI Akuntansi</td>
                    <td><span class="badge text-bg-secondary">Belum memilih</span></td>
                    <td class="text-end"><button class="btn btn-sm btn-outline-secondary">Reset token</button></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="p-3 d-flex justify-content-between align-items-center small text-secondary">
        <span>Menampilkan 6 dari 642 pemilih</span>
        <nav aria-label="Halaman">
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item disabled"><a class="page-link" href="#">Sebelumnya</a></li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">Berikutnya</a></li>
            </ul>
        </nav>
    </div>
</div>
<!-- Modal tambah pemilih -->
<div class="modal fade" id="modalPemilih" tabindex="-1" aria-labelledby="judulModalPemilih" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5 fw-bold" id="judulModalPemilih">Tambah pemilih</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="nis">NIS</label>
                        <input id="nis" name="nis" class="form-control" inputmode="numeric" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="namaPemilihBaru">Nama lengkap</label>
                        <input id="namaPemilihBaru" name="nama" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label fw-semibold" for="kelas">Kelas</label>
                        <select id="kelas" name="kelas" class="form-select" required>
                            <option value="" selected disabled>Pilih kelas</option>
                            <option>X RPL 1</option>
                            <option>X RPL 2</option>
                            <option>X Akuntansi</option>
                            <option>XI TKR A</option>
                            <option>XI TKR B</option>
                            <option>XI Akuntansi</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan pemilih</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal impor -->
<div class="modal fade" id="modalImpor" tabindex="-1" aria-labelledby="judulModalImpor" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5 fw-bold" id="judulModalImpor">Impor pemilih</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <label class="form-label fw-semibold" for="fileImpor">File CSV</label>
                    <input id="fileImpor" name="file_impor" type="file" accept=".csv" class="form-control" required>
                    <div class="form-text">Kolom yang dibutuhkan: NIS, nama, kelas.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Impor data</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    // Filter sisi klien untuk contoh; ganti dengan query ke database saat backend siap.
    const cari = document.getElementById('cariPemilih');
    const status = document.getElementById('filterStatus');

    function saring() {
        const q = cari.value.toLowerCase(),
            s = status.value;
        document.querySelectorAll('#tabelPemilih tbody tr').forEach(tr => {
            const cocokTeks = tr.textContent.toLowerCase().includes(q);
            const cocokStatus = !s || tr.children[3].textContent.trim() === s;
            tr.style.display = cocokTeks && cocokStatus ? '' : 'none';
        });
    }
    cari.addEventListener('input', saring);
    status.addEventListener('change', saring);
</script>

<?php require BASE_PATH . '/app/views/layouts/admin_footer.php'; ?>
