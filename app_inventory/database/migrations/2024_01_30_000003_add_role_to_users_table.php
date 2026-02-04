<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'user', 'petugas', 'peminjam'])->default('user')->after('email');
            $table->string('no_identitas')->nullable()->after('name');
            $table->string('telepon')->nullable()->after('no_identitas');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
            $table->dropColumn('no_identitas');
            $table->dropColumn('telepon');
        });
    }
};
