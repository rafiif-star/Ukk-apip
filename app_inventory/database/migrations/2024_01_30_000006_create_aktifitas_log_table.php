<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aktifitas_log', function (Blueprint $table) {
            $table->id('id_log');
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('aksi');
            $table->string('modul');
            $table->text('deskripsi')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aktifitas_log');
    }
};
