<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Kategori;
use App\Models\Alat;

echo "Users: " . User::count() . PHP_EOL;
foreach (User::all() as $u) {
    echo "- {$u->email} ({$u->role})" . PHP_EOL;
}

echo "Kategoris: " . Kategori::count() . PHP_EOL;
foreach (Kategori::all() as $k) {
    echo "- {$k->nama_kategori}" . PHP_EOL;
}

echo "Alats: " . Alat::count() . PHP_EOL;
foreach (Alat::all() as $a) {
    echo "- {$a->nama_alat} (stok: {$a->stok})" . PHP_EOL;
}
