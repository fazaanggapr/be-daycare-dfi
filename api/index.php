<?php

// 1. Load Composer Autoloader (WAJIB agar class Illuminate ditemukan)
require_once __DIR__ . '/../vendor/autoload.php';

// 2. Set direktori temporary writable di Vercel
$storagePath = '/tmp/storage';
$directories = [
    $storagePath . '/framework/views',
    $storagePath . '/framework/cache',
    $storagePath . '/framework/sessions',
    $storagePath . '/logs',
    '/tmp/bootstrap/cache',
];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// 3. Set environment variables sebelum bootstrap Laravel dimuat
putenv("APP_STORAGE_PATH={$storagePath}");
putenv("VIEW_COMPILED_PATH={$storagePath}/framework/views");
putenv("LOG_CHANNEL=stderr");
putenv("SESSION_DRIVER=cookie");
putenv("CACHE_STORE=array");

// 4. Load aplikasi Laravel
$app = require_once __DIR__ . '/../bootstrap/app.php';

// 5. Force override path storage di level instance aplikasi
$app->useStoragePath($storagePath);

// 6. Jalankan request
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);