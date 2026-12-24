<?php

declare(strict_types=1);

function app_base_prefix(): string
{
    global $config;

    if (!empty($config['base_url'])) {
        return rtrim((string) $config['base_url'], '/');
    }

    static $prefix = null;
    if ($prefix !== null) {
        return $prefix;
    }

    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $appRoot = realpath(BASE_PATH);

    if ($docRoot && $appRoot && str_starts_with($appRoot, $docRoot)) {
        $relative = str_replace('\\', '/', substr($appRoot, strlen($docRoot)));
        $prefix = rtrim($relative, '/');
    } else {
        $prefix = '';
    }

    return $prefix;
}

function base_url(string $path = ''): string
{
    $prefix = app_base_prefix();
    $cleanPath = ltrim($path, '/');

    if ($cleanPath === '') {
        return $prefix === '' ? '/' : $prefix . '/';
    }

    return ($prefix === '' ? '' : $prefix) . '/' . $cleanPath;
}

function asset_url(string $path): string
{
    return base_url('assets/' . ltrim($path, '/'));
}

function upload_url(string $path): string
{
    return base_url('uploads/' . ltrim($path, '/'));
}

function redirect(string $path): never
{
    header('Location: ' . base_url($path));
    exit;
}
