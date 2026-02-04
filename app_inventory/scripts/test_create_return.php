<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Foundation\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Peminjaman;
use App\Models\Pengembalian;

$p = Peminjaman::where('status','menunggu')->first();
if (!$p) {
    echo "No pending peminjaman\n";
    exit;
}
$p->update(['status' => 'disetujui']);
echo "Peminjaman set to disetujui: {$p->id_peminjaman}\n";

$tgl_pengembalian = date('Y-m-d', strtotime($p->tgl_rencana_kembali . ' + 3 days'));
$jumlah = 1;
$peng = Pengembalian::create([
    'id_peminjaman' => $p->id_peminjaman,
    'tgl_pengembalian' => $tgl_pengembalian,
    'jumlah_dikembalikan' => $jumlah,
    'kondisi_alat' => 'baik',
    'catatan' => 'test from script',
    'denda' => 0,
    'keterangan_denda' => null,
    'diterima_oleh' => 1,
]);

$p->alat->increment('stok', $jumlah);

$perDayRate = 5000;
$rencana = \Carbon\Carbon::parse($p->tgl_rencana_kembali);
$aktual = \Carbon\Carbon::parse($tgl_pengembalian);
$late = max(0, $rencana->diffInDays($aktual));
$denda = $late * $perDayRate * $jumlah;
$peng->update(['denda' => $denda, 'keterangan_denda' => $late > 0 ? "Telat {$late} hari" : null]);

if ($jumlah == $p->jumlah) {
    $p->update(['status' => 'dikembalikan', 'tgl_kembali_aktual' => $tgl_pengembalian]);
}

echo "Pengembalian created id: {$peng->id_pengembalian} denda: {$peng->denda}\n";
