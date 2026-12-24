<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Khusus PHP 8.1+ dengan MySQLi, aktifkan ini agar error query SQL ikut tampil jelas:
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

session_start();
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Method tidak diizinkan");
}


$nourut = $_POST['no_urut'];
$namaketua = $_POST['nama_ketua'];
$kelasketua = $_POST['kelas_ketua'];
$namawakil = $_POST['nama_wakil'];
$kelaswakil = $_POST['kelas_wakil'];
$visi = $_POST['visi'];
$misi = $_POST['misi'];
$foto = $_FILES['foto'] ?? null;

if (!$foto || $foto['error'] !== UPLOAD_ERR_OK) {
    exit('Data atau file foto tidak valid');
}

// Validasi ekstensi, ukuran maks 2 MB
$allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
$ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
$maxsize = 2 * 1024 * 1024;

if (!in_array($ext, $allowedExt, true)) {
    exit('Format foto harus JPG, JPEG, PNG, atau WEBP.');
}

if ($foto['size'] > $maxsize) {
    exit('Ukuran foto maksimal 2 MB.');
}

// File jadi nama unik biar ga overwrite
$uploadDir = __DIR__ . '/fotokandidat/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$namaFileBaru = uniqid('img_', true) . '.' . $ext;
$targetPath = $uploadDir . $namaFileBaru;

// Periksa kalau file udah pindah apa belom
if (!move_uploaded_file($foto['tmp_name'], $targetPath)) {
    exit('Gagal memindahkan file ke folder uploads.');
}

// Proses insert
try {


    $qry = "INSERT INTO kandidat (
no_urut,
nama_ketua,
kelas_ketua,
nama_wakil,
kelas_wakil,
visi,
misi,
foto
) VALUES(?,?,?,?,?,?,?,?)";
    $stmt = $conn->prepare($qry);
    $stmt->bind_param("isssssss", $nourut, $namaketua, $kelasketua, $namawakil, $kelaswakil, $visi, $misi, $namaFileBaru);
    $stmt->execute();

    echo "Data tersimpan";
    $stmt->close;
} catch (mysqli_sql_exception $e) {
    if (file_exists($targetPath)) {
        unlink($targetPath);
    }
    die('Error Query: ' . $e->getMessage());
}

$stmt->close();
$conn->close();
