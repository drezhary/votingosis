<?php

declare(strict_types=1);

/**
 * Validasi dan simpan gambar upload dengan pemeriksaan ekstensi, ukuran, dan MIME asli.
 *
 * @return array{ok: bool, filename: ?string, error: ?string}
 */
function upload_image(array $file, string $subdir = 'kandidat'): array
{
    global $config;

    $errorCode = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($errorCode !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'filename' => null, 'error' => 'File foto gagal diunggah.'];
    }

    $maxMb = (int) ($config['upload_max_mb'] ?? 2);
    $maxBytes = $maxMb * 1024 * 1024;
    if (($file['size'] ?? 0) > $maxBytes) {
        return ['ok' => false, 'filename' => null, 'error' => "Ukuran foto maksimal {$maxMb} MB."];
    }

    $allowedExt = $config['allowed_image_ext'] ?? ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        return ['ok' => false, 'filename' => null, 'error' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.'];
    }

    $allowedMime = $config['allowed_mime'] ?? [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file((string) $file['tmp_name']);
    if ($mime === false || !isset($allowedMime[$mime])) {
        return ['ok' => false, 'filename' => null, 'error' => 'Isi file bukan gambar yang valid.'];
    }

    $safeExt = $allowedMime[$mime];
    $baseDir = rtrim((string) ($config['upload_dir'] ?? BASE_PATH . '/uploads'), '/');
    $targetDir = $baseDir . '/' . trim($subdir, '/');

    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
        return ['ok' => false, 'filename' => null, 'error' => 'Gagal menyiapkan folder upload.'];
    }

    $filename = uniqid('img_', true) . '.' . $safeExt;
    $targetPath = $targetDir . '/' . $filename;

    if (!move_uploaded_file((string) $file['tmp_name'], $targetPath)) {
        return ['ok' => false, 'filename' => null, 'error' => 'Gagal menyimpan file foto.'];
    }

    return ['ok' => true, 'filename' => $filename, 'error' => null];
}

function delete_upload(?string $filename, string $subdir = 'kandidat'): void
{
    global $config;

    if ($filename === null || $filename === '') {
        return;
    }

    $baseDir = rtrim((string) ($config['upload_dir'] ?? BASE_PATH . '/uploads'), '/');
    $path = $baseDir . '/' . trim($subdir, '/') . '/' . basename($filename);
    if (is_file($path)) {
        @unlink($path);
    }
}
