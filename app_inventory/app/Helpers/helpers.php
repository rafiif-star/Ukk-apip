<?php

use App\Helpers\ActivityLogger;

if (!function_exists('logActivity')) {
    function logActivity($aksi, $modul, $deskripsi = null)
    {
        ActivityLogger::log($aksi, $modul, $deskripsi);
    }
}
