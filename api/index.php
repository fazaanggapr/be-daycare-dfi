<?php

// Buat direktori temporer di Vercel serverless
$tmpDirs = ['/tmp/views', '/tmp/cache'];
foreach ($tmpDirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

require __DIR__ . '/../public/index.php';