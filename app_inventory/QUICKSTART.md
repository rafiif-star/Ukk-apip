# QUICKSTART - Panduan Cepat Sistem Manajemen Peminjaman Alat

## 🚀 Start Server

```bash
cd c:\Users\Hp\Documents\app_inventory
php artisan serve
```

Buka browser: **http://localhost:8000**

---

## 📝 Login Credentials

### Admin Account
```
Email: admin@example.com
Password: password123
```

### Regular User Account
```
Email: user@example.com
Password: password123
```

---

## 📋 Menu Navigation

Setelah login, Anda akan melihat navigation menu dengan fitur berikut:

### Untuk Semua User:
- **Dashboard** - Statistik & overview sistem
- **Alat** - Lihat daftar alat yang tersedia
- **Kategori** - Lihat kategori alat
- **Peminjaman** - Ajukan & kelola peminjaman
- **Pengembalian** - Lihat pengembalian alat
- **Pinjaman Saya** - Lihat peminjaman pribadi

### Untuk Admin (Menu Tambahan):
- **Users** - Manage user accounts
- **Activity Log** - Lihat log semua aktivitas
- **Report** - Cetak laporan peminjaman/pengembalian

---

## 🎯 Workflow Umum

### Skenario 1: Admin Menambah Alat Baru

1. Login dengan akun admin
2. Klik menu **Alat**
3. Klik tombol **+ Tambah Alat**
4. Isi form:
   - Nama Alat: `Printer Xerox`
   - Kategori: `Elektronik`
   - Stok: `3`
   - Kondisi: `baik`
   - No. Seri: `PRINTER-001`
   - Deskripsi: (optional)
5. Klik **Simpan**

### Skenario 2: User Ajukan Peminjaman

1. Login dengan akun user
2. Klik menu **Peminjaman**
3. Klik tombol **+ Ajukan Peminjaman**
4. Isi form:
   - Pilih Alat: `Laptop Dell XPS 13`
   - Jumlah: `1`
   - Tanggal Peminjaman: `2026-01-30`
   - Tanggal Rencana Kembali: `2026-02-05`
   - Keterangan: `Untuk project meeting klien`
5. Klik **Ajukan**
6. Status akan menjadi **Menunggu Approval**

### Skenario 3: Admin Approve Peminjaman

1. Login dengan akun admin
2. Klik menu **Peminjaman**
3. Lihat peminjaman dengan status **Menunggu**
4. Klik tombol **Setujui** pada peminjaman yang dipilih
5. Stok alat otomatis berkurang
6. Status berubah menjadi **Disetujui**

### Skenario 4: Admin Catat Pengembalian Alat

1. Login dengan akun admin
2. Klik menu **Pengembalian**
3. Klik tombol **+ Catat Pengembalian**
4. Isi form:
   - Pilih Peminjaman: (pilih peminjaman dengan status Disetujui)
   - Tanggal Pengembalian: `2026-02-05`
   - Jumlah Dikembalikan: `1`
   - Kondisi Alat: `baik`
   - Catatan: (optional)
   - Denda: `0` (jika tidak ada keterlambatan)
5. Klik **Simpan**
6. Stok alat otomatis bertambah
7. Status peminjaman otomatis berubah menjadi **Dikembalikan**

### Skenario 5: Cetak Laporan

1. Login dengan akun admin
2. Klik menu **Report**
3. Pilih tipe laporan:
   - **Peminjaman** - Filter by status & tanggal → Cetak PDF
   - **Pengembalian** - Filter by kondisi & tanggal → Cetak PDF
4. Klik tombol **Print** untuk generate PDF

---

## 🔍 Fitur Utama

### ✅ Master Data Management

#### Manage Alat
- View list alat dengan stok real-time
- Create alat baru dengan kategori
- Edit informasi alat
- Delete alat yang tidak diperlukan
- Filter by kategori
- Track kondisi alat (baik/rusak/hilang)

#### Manage Kategori
- Create kategori alat baru
- Edit nama & deskripsi kategori
- Delete kategori (jika tidak ada alat di dalamnya)

### ✅ Peminjaman Management

#### User Side:
- Ajukan permintaan peminjaman
- Specify alat, jumlah, & tanggal rencana kembali
- Edit/Delete peminjaman (hanya status "Menunggu")
- View peminjaman pribadi

#### Admin Side:
- View semua permintaan peminjaman
- Approve peminjaman (stok otomatis berkurang)
- Reject peminjaman dengan alasan
- View peminjaman by status
- Filter by tanggal

### ✅ Pengembalian Management

#### Admin Side:
- Create record pengembalian
- Track kondisi alat saat dikembalikan
- Add denda untuk keterlambatan
- Edit/Delete pengembalian record
- Stok otomatis restore saat pengembalian
- Auto-update peminjaman status

### ✅ User Management (Admin Only)

- Create user baru dengan role (admin/user)
- Edit user information
- Delete user dari sistem
- Assign role dan permissions

### ✅ Reports & Analytics

#### Activity Log:
- View semua aktivitas sistem
- Filter by user, modul, & tanggal
- Export to PDF

#### Loan Report:
- View semua peminjaman
- Filter by status & tanggal range
- Group by user
- Export to PDF

#### Return Report:
- View semua pengembalian
- Filter by kondisi alat & tanggal
- Track denda
- Export to PDF

#### My Loans:
- User view peminjaman pribadi
- Real-time status tracking
- See approval/rejection status

---

## 📊 Dashboard Overview

Dashboard menampilkan:
- **Total Alat** - Jumlah seluruh alat di sistem
- **Total Kategori** - Jumlah kategori alat
- **Peminjaman Menunggu** - Permintaan peminjaman yang belum di-approve
- **Peminjaman Aktif** - Peminjaman yang sedang berlangsung
- **Quick Actions** - Tombol cepat untuk fitur utama
- **Daftar Alat Terbaru** - Tabel 5 alat terbaru

---

## ⚙️ Settings & Profile

### Edit Profile:
1. Klik nama Anda di top-right menu
2. Klik **Profile**
3. Edit informasi pribadi
4. Change password (optional)

---

## 🔐 Security Features

✅ Password hashing dengan bcrypt  
✅ Email verification untuk user baru  
✅ Role-based access control (RBAC)  
✅ Activity logging untuk audit trail  
✅ CSRF token protection  
✅ XSS protection  

---

## 📱 Mobile Responsive

Interface fully responsive untuk:
- Desktop
- Tablet
- Mobile Phone

Menu otomatis collapse menjadi hamburger menu di mobile.

---

## ❓ Troubleshooting

### Server tidak mau start
```bash
# Clear cache
php artisan cache:clear
php artisan config:clear

# Restart server
php artisan serve
```

### Database error
```bash
# Fresh migration dengan seeder
php artisan migrate:fresh --seed
```

### Can't access /dashboard
- Pastikan sudah login
- Check email verification status

### Alat tidak muncul di list peminjaman
- Pastikan stok alat > 0
- Check kategori alat sudah ada
- Refresh halaman

---

## 📞 Tips & Tricks

1. **Lihat semua menu** - Scroll di navigation bar (mobile) atau lihat horizontal menu (desktop)
2. **Bulk actions** - Tidak tersedia, delete one-by-one
3. **Undo delete** - Tidak tersedia, hati-hati saat delete
4. **Export data** - Gunakan Print Report untuk PDF
5. **Activity audit** - Lihat Activity Log untuk track semua perubahan

---

## 🎓 Demo Scenario

Untuk test aplikasi dengan skenario lengkap:

1. **Login sebagai Admin** (admin@example.com)
2. **Create kategori baru** jika diperlukan
3. **Add 3 alat baru** ke sistem
4. **Logout** dan **Login sebagai User** (user@example.com)
5. **Ajukan peminjaman** untuk salah satu alat
6. **Logout** dan **Login sebagai Admin lagi**
7. **Approve peminjaman** yang diajukan user
8. **Catat pengembalian** alat
9. **Lihat activity log** untuk track semua aktivitas
10. **Cetak laporan** untuk verifikasi

---

## 📞 Support

Untuk help lebih lanjut:
- Baca `PERBAIKAN_DOKUMENTASI.md`
- Baca `README.md`
- Baca `SETUP.md`

Terima kasih!  
**Updated: 30 Jan 2026**

# Paste this:
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Administrator',
    'email' => 'admin@localhost.test',
    'password' => Hash::make('password123'),
    'role' => 'admin',
    'no_identitas' => '1234567890',
    'telepon' => '082xxxxxxxx'
]);

# Type: exit
```

---

## Login to Application

- **URL**: http://localhost:8000
- **Email**: admin@localhost.test
- **Password**: password123

---

## What You Can Do Now

### As Admin:
✅ Create/Edit/Delete Users  
✅ Create/Edit/Delete Equipment Categories  
✅ Create/Edit/Delete Equipment  
✅ Approve/Reject Loan Requests  
✅ Process Equipment Returns  
✅ View Activity Logs  
✅ Generate Reports  
✅ Export Reports to PDF  

### As User:
✅ Register Account  
✅ View Available Equipment  
✅ Submit Loan Requests  
✅ Track Own Loans  
✅ View Personal Loan History  

---

## File Structure Overview

```
app_inventory/
├── app/
│   ├── Models/              (6 models: User, Alat, Kategori, Peminjaman, Pengembalian, AktifitasLog)
│   ├── Http/Controllers/    (6 controllers: Alat, Kategori, User, Peminjaman, Pengembalian, Report)
│   ├── Http/Middleware/     (AdminMiddleware for role checking)
│   ├── Policies/            (PeminjamanPolicy for authorization)
│   └── Helpers/             (ActivityLogger class & helpers.php)
├── database/
│   └── migrations/          (6 migration files for all tables)
├── resources/
│   └── views/               (28 Blade templates)
│       ├── alat/            (4 views)
│       ├── kategori/        (4 views)
│       ├── users/           (4 views)
│       ├── peminjaman/      (4 views)
│       ├── pengembalian/    (4 views)
│       └── reports/         (4 views + 2 PDF views)
├── routes/
│   └── web.php              (45+ routes)
└── documentation/
    ├── SETUP.md             (Installation guide)
    ├── FITUR_CHECKLIST.md   (Feature verification)
    ├── ROUTES_API.md        (API documentation)
    ├── PROJECT_CHECKLIST.md (Deployment checklist)
    └── QUICKSTART.md        (This file)
```

---

## Database Schema Summary

| Table | Fields | Purpose |
|-------|--------|---------|
| **users** | id, name, email, password, role, no_identitas, telepon | User accounts with roles |
| **kategori** | id_kategori, nama_kategori, deskripsi | Equipment categories |
| **alat** | id_alat, nama_alat, id_kategori, stok, kondisi, no_seri, deskripsi | Equipment inventory |
| **peminjaman** | id_peminjaman, user_id, id_alat, jumlah, status, tgl_peminjaman, tgl_rencana_kembali, disetujui_oleh | Loan requests |
| **pengembalian** | id_pengembalian, id_peminjaman, tgl_pengembalian, kondisi_alat, denda, diterima_oleh | Return tracking |
| **aktifitas_log** | id_log, user_id, aksi, modul, deskripsi, ip_address | Audit trail |

---

## Most Used Routes

| Action | URL | Method |
|--------|-----|--------|
| Dashboard | `/dashboard` | GET |
| Manage Users | `/users` | GET/POST/PUT/DELETE |
| Manage Kategori | `/kategori` | GET/POST/PUT/DELETE |
| Manage Alat | `/alat` | GET/POST/PUT/DELETE |
| Loan Requests | `/peminjaman` | GET/POST |
| Approve Loan | `/peminjaman/{id}/approve` | POST |
| Returns | `/pengembalian` | GET/POST |
| Activity Log | `/reports/aktifitas-log` | GET |
| Loan Report | `/reports/peminjaman` | GET |
| Return Report | `/reports/pengembalian` | GET |

---

## Common Commands for Development

```bash
# Watch assets for changes
npm run dev

# View logs
php artisan logs:tail

# Reset database (⚠️ data will be lost)
php artisan migrate:fresh

# Run tinker REPL
php artisan tinker

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

---

## If Something Goes Wrong

### Error: "Connection refused"
- Make sure MySQL is running
- Check database credentials in `.env`

### Error: "Class not found"
- Run: `composer dump-autoload`

### Error: "Table doesn't exist"
- Run: `php artisan migrate`

### Assets not loading (no styling)
- Run: `npm run build`

### Pages blank or 500 error
- Check logs: `php artisan logs:tail`
- Check `.env` is configured
- Run: `php artisan config:clear`

---

## Next Steps

1. **Read**: SETUP.md for detailed installation
2. **Test**: Use FITUR_CHECKLIST.md to verify all features
3. **Deploy**: Follow PROJECT_CHECKLIST.md for production
4. **Integrate**: Add to your actual infrastructure

---

## Support Files

- **SETUP.md** - Full installation with troubleshooting
- **FITUR_CHECKLIST.md** - Test every feature
- **ROUTES_API.md** - All endpoints documented
- **PROJECT_CHECKLIST.md** - Deployment checklist

---

## Tech Stack

| Component | Technology |
|-----------|------------|
| Backend | Laravel 12 |
| Database | MySQL 8.0+ |
| Frontend | Blade + Tailwind CSS |
| Reports | barryvdh/laravel-dompdf |
| Auth | Laravel Breeze |
| ORM | Eloquent |

---

## Key Features Implemented

✅ Complete CRUD for 5 entities (Users, Kategori, Alat, Peminjaman, Pengembalian)  
✅ Role-based access control (Admin/User)  
✅ Loan approval workflow (Submit → Approve/Reject → Return)  
✅ Equipment condition tracking (Good/Light Damage/Heavy Damage)  
✅ Automatic activity logging for audit trail  
✅ PDF report generation  
✅ Responsive design for mobile & desktop  
✅ Form validation & error handling  
✅ Pagination for data lists  
✅ Advanced filtering & searching  

---

**Version**: 1.0  
**Created**: 30 Januari 2024  
**Status**: Ready for Deployment ✅

For detailed information, see the other documentation files (SETUP.md, FITUR_CHECKLIST.md, ROUTES_API.md, PROJECT_CHECKLIST.md)
