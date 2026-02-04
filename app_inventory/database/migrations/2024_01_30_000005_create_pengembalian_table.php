<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id('id_pengembalian');
            $table->foreignId('id_peminjaman')->references('id_peminjaman')->on('peminjaman')->onDelete('cascade');
            $table->date('tgl_pengembalian');
            $table->integer('jumlah_dikembalikan');
            $table->enum('kondisi_alat', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
            $table->text('catatan')->nullable();
            $table->integer('denda')->default(0);
            $table->text('keterangan_denda')->nullable();
            $table->foreignId('diterima_oleh')->nullable()->references('id')->on('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
