# Sistem Manajemen Peminjaman Alat

Aplikasi web lengkap untuk mengelola peminjaman dan pengembalian alat dengan fitur-fitur adminrasi dan reporting.

## Fitur Utama

### 1. **Authentication & Authorization**
- ✅ Login / Logout
- ✅ Registrasi User
- ✅ Role-based Access Control (Admin & User)

### 2. **CRUD Alat**
- ✅ Tambah, Edit, Hapus, Lihat Alat
- ✅ Kelola Stok Alat
- ✅ Tracking Kondisi Alat (Baik, Rusak, Hilang)
- ✅ No. Seri untuk Identifikasi Unik

### 3. **CRUD Kategori**
- ✅ Mengelola Kategori Alat
- ✅ Relasi dengan Alat
- ✅ Deskripsi Kategori

### 4. **CRUD User (Admin Only)**
- ✅ Mengelola User Sistem
- ✅ Set Role (Admin/User)
- ✅ Informasi User (No. Identitas, Telepon)

### 5. **CRUD Peminjaman**
- ✅ **User**: Mengajukan Peminjaman Alat
- ✅ **Admin**: Menyetujui/Menolak Peminjaman
- ✅ Tracking Status Peminjaman (Menunggu, Disetujui, Ditolak, Dikembalikan)
- ✅ Edit Peminjaman (Jika Menunggu Persetujuan)
- ✅ Notifikasi Otomatis Status Perubahan

### 6. **CRUD Pengembalian**
- ✅ **Admin**: Menerima Pengembalian Alat
- ✅ Tracking Kondisi Alat saat Dikembalikan
- ✅ Perhitungan Denda Otomatis
- ✅ Catatan Kerusakan/Masalah

### 7. **Log Aktivitas**
- ✅ Mencatat semua aktivitas user
- ✅ Filter berdasarkan user, aksi, modul
- ✅ Tracking IP Address & User Agent

### 8. **Laporan & Cetak**
- ✅ Laporan Peminjaman (Filter & Export PDF)
- ✅ Laporan Pengembalian (Filter & Export PDF)
- ✅ Laporan Aktivitas Sistem
- ✅ Daftar Peminjaman Saya (User)

## Struktur Database

### Tabel Utama
1. **users** - Data User
2. **kategori** - Kategori Alat
3. **alat** - Data Alat
4. **peminjaman** - Riwayat Peminjaman
5. **pengembalian** - Riwayat Pengembalian
6. **aktifitas_log** - Log Aktivitas Sistem

## Setup & Installation

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL/MariaDB

### Langkah Instalasi

1. **Install Dependencies**
```bash
cd c:\Users\Hp\Documents\app_inventory
composer install
npm install
```

2. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Update Database Configuration**
Edit file `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=app_inventory
DB_USERNAME=root
DB_PASSWORD=
```

4. **Run Migrations**
```bash
php artisan migrate
```

5. **Build Assets**
```bash
npm run build
```

6. **Start Server**
```bash
php artisan serve
```

Akses: `http://localhost:8000`

## Default Credentials

Setelah migrasi, buat user admin dengan tinker:
```bash
php artisan tinker

$user = App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => Hash::make('password'),
    'role' => 'admin',
    'no_identitas' => '1234567890',
    'telepon' => '08123456789'
]);
exit
```

## Route List

### Public Routes
- `GET /` - Home Page
- `GET /login` - Login
- `GET /register` - Register

### Authenticated Routes
- `GET /dashboard` - Dashboard
- `GET /profile` - Profile User

### User Routes
- `GET /peminjaman` - Daftar Peminjaman Saya
- `GET /peminjaman/create` - Ajukan Peminjaman
- `GET /alat` - Daftar Alat
- `GET /reports/my-loans` - Laporan Peminjaman Saya

### Admin Routes
- `GET /users` - Kelola User
- `GET /alat` - Kelola Alat (CRUD)
- `GET /kategori` - Kelola Kategori (CRUD)
- `GET /peminjaman` - Kelola Peminjaman (Approve/Reject)
- `GET /pengembalian` - Kelola Pengembalian
- `GET /reports/aktifitas` - Log Aktivitas
- `GET /reports/peminjaman` - Laporan Peminjaman
- `GET /reports/pengembalian` - Laporan Pengembalian

## File Structure

```
app_inventory/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AlatController.php
│   │   │   ├── KategoriController.php
│   │   │   ├── UserController.php
│   │   │   ├── PeminjamanController.php
│   │   │   ├── PengembalianController.php
│   │   │   └── ReportController.php
│   │   ├── Middleware/
│   │   │   └── AdminMiddleware.php
│   │   └── Requests/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Alat.php
│   │   ├── Kategori.php
│   │   ├── Peminjaman.php
│   │   ├── Pengembalian.php
│   │   └── AktifitasLog.php
│   ├── Policies/
│   │   └── PeminjamanPolicy.php
│   ├── Helpers/
│   │   ├── ActivityLogger.php
│   │   └── helpers.php
│   └── Providers/
│       └── AppServiceProvider.php
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2024_01_30_000001_create_kategori_table.php
│   │   ├── 2024_01_30_000002_create_alat_table.php
│   │   ├── 2024_01_30_000003_add_role_to_users_table.php
│   │   ├── 2024_01_30_000004_create_peminjaman_table.php
│   │   ├── 2024_01_30_000005_create_pengembalian_table.php
│   │   └── 2024_01_30_000006_create_aktifitas_log_table.php
│   ├── factories/
│   │   └── UserFactory.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   ├── views/
│   │   ├── dashboard.blade.php
│   │   ├── alat/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   ├── kategori/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   ├── users/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   ├── peminjaman/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   ├── pengembalian/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   └── reports/
│   │       ├── aktifitas-log.blade.php
│   │       ├── peminjaman.blade.php
│   │       ├── pengembalian.blade.php
│   │       ├── my-loans.blade.php
│   │       ├── peminjaman-pdf.blade.php
│   │       └── pengembalian-pdf.blade.php
│   ├── css/
│   │   └── app.css
│   └── js/
│       ├── app.js
│       └── bootstrap.js
├── routes/
│   ├── web.php
│   ├── auth.php
│   └── console.php
├── composer.json
├── package.json
├── vite.config.js
└── tailwind.config.js
```

## Helper Functions

### Activity Logging
```php
logActivity('CREATE', 'Alat', 'Membuat alat: Komputer Desktop');
logActivity('UPDATE', 'Peminjaman', 'Mengubah peminjaman ID: 5');
logActivity('DELETE', 'User', 'Menghapus user: John Doe');
```

## Middleware

### AdminMiddleware
Melindungi rute yang hanya bisa diakses admin:
```php
Route::middleware('admin')->group(function () {
    // Admin routes
});
```

## Policies

### PeminjamanPolicy
Mengatur siapa yang bisa melakukan aksi terhadap peminjaman:
- `view` - User bisa lihat peminjaman sendiri, Admin bisa lihat semua
- `update` - User bisa edit jika status 'menunggu'
- `approve` - Hanya Admin yang bisa approve

## Security Features

1. ✅ CSRF Protection
2. ✅ Password Hashing (Bcrypt)
3. ✅ SQL Injection Prevention (Eloquent ORM)
4. ✅ XSS Protection (Blade Template)
5. ✅ Authentication & Authorization
6. ✅ Activity Logging untuk Audit Trail

## Performance Tips

1. Gunakan eager loading dengan `->with()` untuk menghindari N+1 queries
2. Pagination untuk data besar menggunakan `->paginate()`
3. Indexing pada kolom yang sering dicari

## Dependencies

- **laravel/breeze** - Authentication scaffolding
- **barryvdh/laravel-dompdf** - PDF generation
- **tailwindcss** - CSS framework
- **alpinejs** - JS framework (optional)

## Troubleshooting

### Migration Error
```bash
php artisan migrate:fresh --seed
```

### Cache Issue
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Composer Update
```bash
composer update
composer dump-autoload -o
```

## Support & Documentation

- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS](https://tailwindcss.com)
- [DomPDF](https://github.com/barryvdh/laravel-dompdf)

## License

MIT License - Copyright © 2024

---

**Dikembangkan dengan ❤️ menggunakan Laravel 12**
