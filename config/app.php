<?php
return [
    'name'              => 'Pemilihan Ketua OSIS',
    'debug'             => true, // ubah ke false di server produksi
    'base_url'          => null, // null = deteksi otomatis (cocok untuk subfolder maupun root domain)
    'upload_dir'        => dirname(__DIR__) . '/uploads',
    'upload_max_mb'     => 2,
    'allowed_image_ext' => ['jpg', 'jpeg', 'png', 'webp'],
    'allowed_mime'      => [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ],
];
