<?php

$public = [
    'welcome',
    'tentang',
    'galeri',
    'ekskul',
    'ekskul.show',
    'berita.index',
    'berita.show',
    'ppdb.index',
    'ppdb.create',
    'ppdb.store',
    'ppdb.check',
    'login',
];

$common = [
    ...$public,
    'logout',
    'profile.*',
    'notifications.*',
    'storage.local',
    'storage.local.upload',
];

return [
    'groups' => [

        // Halaman publik & auth (belum login)
        'guest' => [
            'sanctum.csrf-cookie',
            'pwa.manifest',
            ...$public,
            'letters.verify',
            'receipt.verify',
            'honor.verify',
            'report-cards.verify',
            'midtrans.callback',
            'password.request',
            'password.email',
            'password.reset',
            'password.store',
            'verification.notice',
            'verification.verify',
            'verification.send',
            'password.confirm',
            'password.update',
            'logout',
            'storage.local',
        ],

        // Per-role: hanya routes yang relevan
        'kamad'    => [...$common, 'kamad.*'],
        'operator' => [...$common, 'operator.*', 'storage.local'],
        'keuangan' => [...$common, 'keuangan.*'],
        'guru'     => [...$common, 'guru.*'],
        'siswa'    => [...$common, 'siswa.*'],

    ],
];
