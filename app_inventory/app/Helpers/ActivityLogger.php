<?php

namespace App\Helpers;

use App\Models\AktifitasLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    public static function log($aksi, $modul, $deskripsi = null)
    {
        if (Auth::check()) {
            AktifitasLog::create([
                'user_id' => Auth::id(),
                'aksi' => $aksi,
                'modul' => $modul,
                'deskripsi' => $deskripsi,
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
            ]);
        }
    }
}
