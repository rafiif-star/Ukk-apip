<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Kategori;

try {
    $k = Kategori::create(['nama_kategori' => 'ScriptTest_' . time(), 'deskripsi' => 'Created by script']);
    echo "OK: created kategori id=" . ($k->id_kategori ?? 'unknown') . PHP_EOL;
} catch (Throwable $e) {
    echo "ERR: " . $e->getMessage() . PHP_EOL;
}
