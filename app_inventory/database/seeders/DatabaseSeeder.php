<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Alat;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create three default users only: admin, petugas, peminjam
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'petugas@example.com'],
            [
                'name' => 'Petugas',
                'password' => bcrypt('password123'),
                'role' => 'petugas',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'peminjam@example.com'],
            [
                'name' => 'Peminjam',
                'password' => bcrypt('password123'),
                'role' => 'peminjam',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User',
                'password' => bcrypt('password123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        // Create test categories
        $kategori1 = Kategori::firstOrCreate(
            ['nama_kategori' => 'Elektronik'],
            ['deskripsi' => 'Peralatan elektronik dan komputer']
        );

        $kategori2 = Kategori::firstOrCreate(
            ['nama_kategori' => 'Furniture'],
            ['deskripsi' => 'Perabotan dan meja kerja']
        );

        $kategori3 = Kategori::firstOrCreate(
            ['nama_kategori' => 'Alat Tulis'],
            ['deskripsi' => 'Alat tulis kantor dan percetakan']
        );

        // Create test equipment
        Alat::firstOrCreate(
            ['nama_alat' => 'Laptop Dell'],
            [
                'id_kategori' => $kategori1->id_kategori,
                'stok' => 5,
                'no_seri' => 'DELL-001',
                'kondisi' => 'baik',
                'deskripsi' => 'Laptop Dell Latitude i5'
            ]
        );

        Alat::firstOrCreate(
            ['nama_alat' => 'Proyektor'],
            [
                'id_kategori' => $kategori1->id_kategori,
                'stok' => 3,
                'no_seri' => 'PROJ-001',
                'kondisi' => 'baik',
                'deskripsi' => 'Proyektor Canon LV-X320'
            ]
        );

        Alat::firstOrCreate(
            ['nama_alat' => 'Meja Kerja'],
            [
                'id_kategori' => $kategori2->id_kategori,
                'stok' => 10,
                'no_seri' => 'MEJA-001',
                'kondisi' => 'baik',
                'deskripsi' => 'Meja kerja kayu'
            ]
        );

        Alat::firstOrCreate(
            ['nama_alat' => 'Kursi Kantor'],
            [
                'id_kategori' => $kategori2->id_kategori,
                'stok' => 15,
                'no_seri' => 'KURSI-001',
                'kondisi' => 'baik',
                'deskripsi' => 'Kursi ergonomis'
            ]
        );

        Alat::firstOrCreate(
            ['nama_alat' => 'Printer HP'],
            [
                'id_kategori' => $kategori1->id_kategori,
                'stok' => 2,
                'no_seri' => 'PRINT-001',
                'kondisi' => 'baik',
                'deskripsi' => 'Printer HP LaserJet'
            ]
        );

        Alat::firstOrCreate(
            ['nama_alat' => 'Kertas A4 (Rim)'],
            [
                'id_kategori' => $kategori3->id_kategori,
                'stok' => 50,
                'no_seri' => 'KERTAS-001',
                'kondisi' => 'baik',
                'deskripsi' => 'Kertas A4 80gsm'
            ]
        );
    }
}
