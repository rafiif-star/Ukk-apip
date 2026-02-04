<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AktifitasLog extends Model
{
    protected $table = 'aktifitas_log';
    protected $primaryKey = 'id_log';
    public $timestamps = false;
    protected $fillable = ['user_id', 'aksi', 'modul', 'deskripsi', 'ip_address', 'user_agent'];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relasi: Log milik seorang User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
