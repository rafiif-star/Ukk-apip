<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_pengembalian';
    protected $fillable = ['id_peminjaman', 'tgl_pengembalian', 'jumlah_dikembalikan', 'kondisi_alat', 'catatan', 'denda', 'keterangan_denda', 'diterima_oleh'];

    // Relasi: Pengembalian milik satu Peminjaman
    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    // Relasi: Pengembalian diterima oleh seorang User
    public function penerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diterima_oleh', 'id');
    }
}
