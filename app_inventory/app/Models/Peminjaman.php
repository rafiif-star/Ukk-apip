<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';
    protected $fillable = ['user_id', 'id_alat', 'jumlah', 'tgl_peminjaman', 'tgl_rencana_kembali', 'tgl_kembali_aktual', 'status', 'keterangan', 'disetujui_oleh'];

    // Relasi: Peminjaman milik seorang User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // Relasi: Peminjaman untuk satu Alat
    public function alat(): BelongsTo
    {
        return $this->belongsTo(Alat::class, 'id_alat', 'id_alat');
    }

    // Relasi: Peminjaman disetujui oleh seorang Admin
    public function approver()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh', 'id');
    }

    // Relasi: Satu Peminjaman bisa punya satu Pengembalian
    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class, 'id_peminjaman', 'id_peminjaman');
    }

    // Scope untuk filter status
    public function scopeMenunggu($query)
    {
        return $query->where('status', 'menunggu');
    }

    public function scopeDisetujui($query)
    {
        return $query->where('status', 'disetujui');
    }

    public function scopeDikembalikan($query)
    {
        return $query->where('status', 'dikembalikan');
    }
}
