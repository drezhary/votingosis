<?php
$judulHalaman = 'Terima kasih';
$pemilih = ['nama' => 'Ahmad Fauzi', 'jenis' => 'Siswa']; // ganti dengan data sesi
include_once '_header.php';
?>

<main class="flex-grow-1 d-flex align-items-center justify-content-center p-3">
    <div class="panel p-4 p-sm-5 text-center my-4" style="max-width:460px">
        <div class="mb-3" style="font-size:3.5rem;color:var(--ink)" aria-hidden="true">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <h1 class="h4 fw-bold mb-2">Suaramu sudah tercatat</h1>
        <p class="text-secondary mb-4">Terima kasih sudah ikut memilih. Pilihanmu bersifat rahasia dan tidak dapat diubah.</p>
        <a href="keluar.php" class="btn btn-primary btn-lg w-100">Selesai dan keluar</a>
    </div>
</main>

<?php include_once '_footer.php'; ?>