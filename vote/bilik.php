<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

$judulHalaman = 'Bilik Suara';

// Data contoh. Ganti dengan data dari sesi login dan tabel kandidat.
$pemilih = ['nama' => 'Ahmad Fauzi', 'jenis' => 'Siswa'];
$kandidat = [
    ['id' => 1, 'no' => 1, 'ketua' => 'Dimas Aditya',  'wakil' => 'Putri Maharani', 'kelas' => 'X RPL 1 & X Akuntansi',   'visi' => 'OSIS yang terbuka dan aktif di setiap jurusan.',          'misi' => ['Forum aspirasi bulanan', 'Kegiatan lintas jurusan', 'Laporan kegiatan terbuka']],
    ['id' => 2, 'no' => 2, 'ketua' => 'Raka Pratama',  'wakil' => 'Salsabila Nur',  'kelas' => 'X TKR A & X RPL 2',       'visi' => 'Kegiatan siswa yang berprestasi dan menyenangkan.',        'misi' => ['Kompetisi antar kelas', 'Pelatihan kepemimpinan', 'Pekan kreativitas']],
    ['id' => 3, 'no' => 3, 'ketua' => 'Fajar Ramadhan', 'wakil' => 'Nabila Azzahra', 'kelas' => 'XI TKR B & XI Akuntansi', 'visi' => 'Wadah aspirasi siswa yang didengar dan ditindaklanjuti.', 'misi' => ['Kotak aspirasi digital', 'Tindak lanjut tiap bulan', 'Kolaborasi dengan guru']],
];

require BASE_PATH . '/app/views/layouts/vote_header.php';
?>

<main class="flex-grow-1">
    <form method="post" action="proses.php" id="formSuara" class="vote-wrap px-3 pt-4">
        <?= csrf_field() ?>

        <h1 class="h4 fw-bold mb-1">Pilih satu pasangan calon</h1>
        <p class="text-secondary mb-4">Baca profil tiap kandidat, lalu ketuk kartu untuk memilih. Kamu bisa mengganti pilihan sebelum menekan Kirim suara.</p>

        <div class="row g-3 pb-4">
            <?php foreach ($kandidat as $k): ?>
                <div class="col-md-6 col-lg-4 position-relative">
                    <input class="cand-input" type="radio" name="kandidat" id="k<?= e($k['id']) ?>"
                        value="<?= e($k['id']) ?>" required
                        data-no="<?= e($k['no']) ?>" data-nama="<?= e($k['ketua'] . ' & ' . $k['wakil']) ?>">
                    <label class="cand-card" for="k<?= e($k['id']) ?>">
                        <div class="cand-photo">
                            <i class="bi bi-person" aria-hidden="true"></i>
                            <span class="cand-no"><?= e($k['no']) ?></span>
                            <span class="cand-chosen"><i class="bi bi-check-lg"></i>Dipilih</span>
                        </div>
                        <div class="p-3">
                            <h2 class="h6 fw-bold mb-1"><?= e($k['ketua']) ?> &amp; <?= e($k['wakil']) ?></h2>
                            <div class="text-secondary small mb-3"><?= e($k['kelas']) ?></div>
                            <p class="small mb-2"><strong>Visi:</strong> <?= e($k['visi']) ?></p>
                            <p class="small fw-bold mb-1">Misi</p>
                            <ul class="small mb-0 ps-3">
                                <?php foreach ($k['misi'] as $m): ?>
                                    <li><?= e($m) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Modal konfirmasi -->
        <div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-labelledby="judulKonfirmasi" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title h5 fw-bold" id="judulKonfirmasi">Kirim suara?</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-2">Kamu akan memilih:</p>
                        <div class="d-flex align-items-center gap-3 p-3 rounded" style="background:#f4f5f1">
                            <span class="cand-no" id="konfNo">-</span>
                            <strong id="konfNama">-</strong>
                        </div>
                        <p class="small text-secondary mt-3 mb-0">Suara yang sudah dikirim tidak bisa diubah atau ditarik kembali.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Kembali</button>
                        <button type="submit" class="btn btn-primary">Ya, kirim suara</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</main>

<!-- Bar bawah -->
<div class="vote-bar">
    <div class="vote-wrap d-flex align-items-center gap-3 px-3 py-3">
        <div class="me-auto" aria-live="polite">
            <div class="small text-secondary">Pilihanmu</div>
            <strong id="ringkasPilihan">Belum memilih</strong>
        </div>
        <button type="button" id="tombolKirim" class="btn btn-primary btn-lg" disabled
            data-bs-toggle="modal" data-bs-target="#modalKonfirmasi">Kirim suara</button>
    </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/vote_footer.php'; ?>

<script>
    const radios = document.querySelectorAll('.cand-input');
    const ringkas = document.getElementById('ringkasPilihan');
    const tombol = document.getElementById('tombolKirim');

    radios.forEach(r => r.addEventListener('change', () => {
        const teks = 'No. ' + r.dataset.no + ' - ' + r.dataset.nama;
        ringkas.textContent = teks;
        document.getElementById('konfNo').textContent = r.dataset.no;
        document.getElementById('konfNama').textContent = r.dataset.nama;
        tombol.disabled = false;
    }));
</script>