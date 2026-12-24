<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';
require_admin();

require_once BASE_PATH . '/app/repositories/kandidat_repository.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/kandidat.php');
}

csrf_verify('admin/kandidat.php');

$noUrut = filter_input(INPUT_POST, 'no_urut', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$namaKetua = trim((string) ($_POST['nama_ketua'] ?? ''));
$kelasKetua = trim((string) ($_POST['kelas_ketua'] ?? '')) ?: null;
$namaWakil = trim((string) ($_POST['nama_wakil'] ?? ''));
$kelasWakil = trim((string) ($_POST['kelas_wakil'] ?? '')) ?: null;
$visi = trim((string) ($_POST['visi'] ?? '')) ?: null;
$misi = trim((string) ($_POST['misi'] ?? '')) ?: null;

if ($noUrut === false || $noUrut === null || $namaKetua === '' || $namaWakil === '') {
    flash_set('error', 'No. urut, nama calon ketua, dan nama calon wakil wajib diisi dengan benar.');
    redirect('admin/kandidat.php');
}

$filename = null;
$foto = $_FILES['foto'] ?? null;

if (is_array($foto) && ($foto['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    $upload = upload_image($foto, 'kandidat');
    if (!$upload['ok']) {
        flash_set('error', (string) $upload['error']);
        redirect('admin/kandidat.php');
    }
    $filename = $upload['filename'];
}

try {
    kandidat_create($conn, [
        'no_urut'     => $noUrut,
        'nama_ketua'  => $namaKetua,
        'kelas_ketua' => $kelasKetua,
        'nama_wakil'  => $namaWakil,
        'kelas_wakil' => $kelasWakil,
        'visi'        => $visi,
        'misi'        => $misi,
        'foto'        => $filename,
    ]);

    flash_set('success', 'Kandidat berhasil ditambahkan.');
} catch (mysqli_sql_exception $e) {
    delete_upload($filename, 'kandidat');

    if ((int) $e->getCode() === 1062) {
        flash_set('error', "Nomor urut {$noUrut} sudah digunakan kandidat lain.");
    } else {
        flash_set('error', !empty($config['debug']) ? 'Gagal menyimpan kandidat: ' . $e->getMessage() : 'Gagal menyimpan data kandidat.');
    }
}

redirect('admin/kandidat.php');
