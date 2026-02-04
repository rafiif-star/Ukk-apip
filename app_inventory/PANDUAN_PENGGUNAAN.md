# 🎯 PANDUAN LENGKAP PENGGUNAAN SISTEM MANAJEMEN PEMINJAMAN ALAT

## ⚡ Quick Start

### 1. Server Sudah Running di: **http://127.0.0.1:8000**

### 2. Akun Login (Pilih Salah Satu)

| Email | Password | Role | Akses |
|-------|----------|------|-------|
| admin@example.com | password123 | Admin | Semua fitur |
| petugas@example.com | password123 | Petugas | Alat, Kategori, Pengembalian |
| user@example.com | password123 | User | Peminjaman, Dashboard |
| peminjam@example.com | password123 | Peminjam | Peminjaman saja |

---

## 📚 MODUL KATEGORI (Admin/Petugas Only)

### Akses Menu
Dashboard → Kategori

### Fitur CRUD

#### ✅ CREATE (Tambah Kategori Baru)
1. Klik tombol "+ Tambah Kategori" (warna biru)
2. Isi form:
   - **Nama Kategori** * (wajib) - Misal: "Elektronik"
   - **Deskripsi** (opsional) - Misal: "Peralatan elektronik dan komputer"
3. Klik "Simpan"
4. Sistem akan redirect ke list kategori dengan notifikasi sukses

#### ✅ READ (Lihat Kategori)
1. Dashboard → Kategori
2. Lihat tabel dengan kolom:
   - Nama Kategori
   - Jumlah Alat (auto-count)
   - Deskripsi
   - Aksi (Detail, Edit, Hapus)
3. Klik "Detail" untuk lihat info lengkap + daftar alat dalam kategori

#### ✅ UPDATE (Edit Kategori)
1. Klik tombol "Edit" di row kategori
2. Form akan pre-filled dengan data lama
3. Ubah data sesuai kebutuhan
4. Klik "Simpan"

#### ✅ DELETE (Hapus Kategori)
1. Klik tombol "Hapus" di row kategori
2. Akan muncul dialog konfirmasi "Yakin hapus?"
3. Klik OK untuk hapus, Cancel untuk batal
4. **Catatan**: Kategori yang memiliki alat tidak bisa dihapus (foreign key)

---

## 🔧 MODUL ALAT (Admin/Petugas Only)

### Akses Menu
Dashboard → Alat

### Fitur CRUD

#### ✅ CREATE (Tambah Alat Baru)
1. Klik "+ Tambah Alat" (warna biru)
2. Isi form:
   - **Nama Alat** * (wajib) - Misal: "Laptop Dell"
   - **Kategori** * (wajib) - Pilih dari dropdown
   - **Stok** * (wajib) - Angka (minimal 0)
   - **No. Seri** (opsional) - Misal: "DELL-001"
   - **Kondisi** * (wajib) - Pilih: Baik, Rusak, atau Hilang
   - **Deskripsi** (opsional) - Detail tentang alat
3. Klik "Simpan"

#### ✅ READ (Lihat Daftar Alat)
1. Dashboard → Alat
2. Lihat tabel dengan kolom:
   - Nama Alat
   - Kategori
   - Stok (hijau=ada, merah=habis)
   - No. Seri
   - Kondisi (badge warna)
3. Klik "Detail" untuk info lengkap

#### ✅ UPDATE (Edit Alat)
1. Klik "Edit" di row alat
2. Form pre-filled dengan data
3. Ubah yang perlu diubah
4. Klik "Simpan"
5. **Catatan**: Stok bisa diubah manual di sini

#### ✅ DELETE (Hapus Alat)
1. Klik "Hapus" di row alat
2. Konfirmasi dialog
3. Alat dihapus dari system
4. **Catatan**: Alat yang sudah pernah dipinjam tidak bisa dihapus

---

## 📝 MODUL PEMINJAMAN

### Untuk User/Peminjam - Ajukan Peminjaman

#### ✅ CREATE (Ajukan Peminjaman Baru)
1. Dashboard → Klik "+ Ajukan Peminjaman"
2. Isi form:
   - **Pilih Alat** * - Dropdown hanya tampil alat dengan stok > 0
   - **Jumlah yang Dipinjam** * - Harus ≤ stok tersedia
   - **Tanggal Peminjaman** * - Minimal hari ini
   - **Tanggal Rencana Kembali** * - Harus after tanggal peminjaman
   - **Keterangan** (opsional) - Alasan peminjaman
3. Klik "Ajukan Peminjaman"
4. Status awal = "Menunggu" persetujuan admin

#### ✅ READ (Lihat Peminjaman Saya)
1. Dashboard → Peminjaman
2. User hanya lihat peminjaman mereka sendiri
3. Admin/Petugas lihat semua peminjaman
4. Kolom: User, Alat, Jumlah, Tgl Peminjaman, Status, Aksi

#### ✅ UPDATE (Edit Peminjaman - User)
- **Hanya untuk peminjaman dengan status "Menunggu"**
- **Hanya oleh user yang membuat peminjaman**
1. Klik "Edit" di row peminjaman
2. Bisa ubah:
   - Jumlah
   - Tanggal Rencana Kembali
   - Keterangan
3. Klik "Simpan"

#### ✅ DELETE (Hapus Peminjaman - User)
- **Hanya untuk peminjaman dengan status "Menunggu"**
- **Hanya oleh user yang membuat peminjaman**
1. Klik "Hapus" di row peminjaman
2. Konfirmasi dialog
3. Peminjaman dihapus

---

### Untuk Admin/Petugas - Approve/Reject Peminjaman

#### ✅ APPROVE (Setujui Peminjaman)
1. Dashboard → Peminjaman
2. Cari peminjaman dengan status "Menunggu"
3. Klik tombol "Setuju" (warna hijau)
4. Konfirmasi dialog
5. Sistem akan:
   - Update status → "Disetujui"
   - **Kurangi stok alat secara otomatis**
   - Catat siapa yang approve (admin/petugas)

#### ✅ REJECT (Tolak Peminjaman)
1. Dashboard → Peminjaman
2. Cari peminjaman dengan status "Menunggu"
3. Klik tombol "Tolak" (warna merah)
4. Konfirmasi dialog
5. Sistem akan:
   - Update status → "Ditolak"
   - **Stok tidak berubah**

---

## 🔄 MODUL PENGEMBALIAN (Admin/Petugas Only)

### Akses Menu
Dashboard → Pengembalian

#### ✅ CREATE (Terima Pengembalian)
1. Klik "+ Terima Pengembalian" (warna biru)
2. Isi form:
   - **Peminjaman** * - Dropdown hanya tampil peminjaman status "Disetujui" yang belum dikembalikan
   - **Tanggal Pengembalian** * - Tanggal alat dikembalikan
   - **Jumlah yang Dikembalikan** * - Default = jumlah dipinjam
   - **Kondisi Alat** * - Baik, Rusak Ringan, atau Rusak Berat
   - **Denda (Rp)** (opsional) - Jika ada denda keterlambatan/kerusakan
   - **Keterangan Denda** (opsional) - Alasan denda
   - **Catatan** (opsional) - Catatan tambahan
3. Klik "Terima Pengembalian"
4. Sistem akan otomatis:
   - **Tambah stok alat** sesuai jumlah dikembalikan
   - **Update status peminjaman** → "Dikembalikan"
   - **Catat siapa yang menerima** (diterima_oleh)

#### ✅ READ (Lihat Pengembalian)
1. Dashboard → Pengembalian
2. Lihat tabel dengan kolom:
   - User
   - Alat
   - Jumlah Dikembalikan
   - Tgl Pengembalian
   - Kondisi Alat
   - Denda
   - Aksi

#### ✅ UPDATE (Edit Pengembalian)
1. Klik "Edit" di row pengembalian
2. Bisa ubah:
   - Kondisi Alat
   - Denda
   - Keterangan Denda
   - Catatan
3. Klik "Simpan"
4. **Catatan**: Stok tidak akan berubah lagi

#### ✅ DELETE (Hapus Pengembalian)
1. Klik "Hapus" di row pengembalian
2. Konfirmasi dialog
3. Pengembalian dihapus
4. **HATI-HATI**: Stok yang sudah di-restore tidak akan di-kurangi ulang!

---

## 👥 MODUL USER (Admin Only)

### Akses Menu
Dashboard → Users

#### ✅ CREATE (Tambah User)
1. Klik "+ Tambah User"
2. Isi form:
   - **Nama** * (wajib)
   - **Email** * (wajib, unique)
   - **No. Identitas** (opsional)
   - **Telepon** (opsional)
   - **Role** * - Admin atau User
   - **Password** * (min 8 karakter)
   - **Konfirmasi Password** *
3. Klik "Simpan"

#### ✅ READ (Lihat User)
1. Dashboard → Users
2. Lihat semua users

#### ✅ UPDATE (Edit User)
1. Klik "Edit" di row user
2. Ubah nama, email, role, dll
3. Password kosong = tidak berubah
4. Klik "Simpan"

#### ✅ DELETE (Hapus User)
1. Klik "Hapus"
2. Konfirmasi
3. User dihapus

---

## 📊 LAPORAN & REPORTS (Admin Only)

### 1. Activity Log
- Dashboard → Reports → Activity Log
- Lihat semua aktivitas sistem (create, update, delete)
- Filter berdasarkan user, aksi, module

### 2. Laporan Peminjaman
- Dashboard → Reports → Peminjaman
- Filter by Status, Tanggal
- Bisa print/download PDF

### 3. Laporan Pengembalian
- Dashboard → Reports → Pengembalian
- Filter by Kondisi, Tanggal
- Bisa print/download PDF

### 4. My Loans (User)
- Dashboard → Reports → My Loans
- User lihat riwayat peminjaman mereka

---

## ⚠️ BUSINESS LOGIC & VALIDASI

### Kategori
- ✅ Nama kategori harus unik
- ✅ Tidak bisa dihapus jika punya alat

### Alat
- ✅ Harus pilih kategori
- ✅ No. Seri harus unik (jika ada)
- ✅ Kondisi: Baik, Rusak, atau Hilang
- ✅ Stok tidak boleh negatif

### Peminjaman
- ✅ Alat harus ada stok > 0
- ✅ Jumlah ≤ stok tersedia
- ✅ Tgl rencana kembali harus after tgl peminjaman
- ✅ Hanya bisa edit/delete jika status "Menunggu"
- ✅ Hanya user pembuat yang bisa edit/delete
- ✅ Stok otomatis berkurang saat approve
- ✅ Stok otomatis bertambah saat pengembalian

### Pengembalian
- ✅ Hanya bisa dipilih peminjaman status "Disetujui"
- ✅ Jumlah dikembalikan ≤ jumlah dipinjam
- ✅ Stok otomatis kembali
- ✅ Status peminjaman auto-update menjadi "Dikembalikan"

---

## 🔐 ROLE & PERMISSION

| Fitur | Admin | Petugas | User | Peminjam |
|-------|-------|---------|------|----------|
| Dashboard | ✅ | ✅ | ✅ | ✅ |
| Kategori CRUD | ✅ | ✅ | ❌ | ❌ |
| Alat CRUD | ✅ | ✅ | ❌ | ❌ |
| Lihat Peminjaman | ✅ | ✅ | ✅ | ✅ |
| Ajukan Peminjaman | ✅ | ✅ | ✅ | ✅ |
| Edit Peminjaman Sendiri | ✅ | ✅ | ✅ | ✅ |
| Approve/Reject | ✅ | ✅ | ❌ | ❌ |
| Pengembalian CRUD | ✅ | ✅ | ❌ | ❌ |
| User Management | ✅ | ❌ | ❌ | ❌ |
| Reports | ✅ | ✅ | ✅ | ✅ |

---

## 🆘 TROUBLESHOOTING

### Problem: "Unauthorized access"
- ✅ Pastikan sudah login dengan akun yang tepat
- ✅ Admin untuk akses kategori/alat/pengembalian
- ✅ Check role user di Users menu

### Problem: Stok tidak bertambah saat pengembalian
- ✅ Pastikan peminjaman status "Disetujui" sebelum pengembalian
- ✅ Check jumlah dikembalikan

### Problem: Tidak bisa approve/reject
- ✅ Hanya admin/petugas yang bisa
- ✅ Peminjaman harus status "Menunggu"

### Problem: Form validation error
- ✅ Baca error message dengan seksama
- ✅ Check mandatory fields (ditandai *)
- ✅ No. Seri harus unique jika sudah ada
- ✅ Email harus unik untuk user

---

## 📞 CONTACT & SUPPORT

Untuk pertanyaan atau masalah:
1. Check aplikasi di http://127.0.0.1:8000
2. Server harus tetap running dengan perintah: `php artisan serve`
3. Jika ada error, check file log di `storage/logs/`

---

## ✨ RINGKASAN FITUR

- ✅ **Kategori Management** - Lengkap CRUD
- ✅ **Alat Management** - CRUD dengan stok tracking
- ✅ **Peminjaman** - User ajukan, Admin approve/reject
- ✅ **Pengembalian** - Admin catat, stok auto-restore
- ✅ **Authorization** - Role-based access control
- ✅ **Stock Management** - Auto increase/decrease
- ✅ **Logging** - Activity audit trail
- ✅ **Reports** - Laporan lengkap dengan PDF

**APLIKASI SUDAH SIAP DIGUNAKAN SEPENUHNYA! 🎉**

