# ⚡ QUICK REFERENCE - Sistem Manajemen Peminjaman Alat

## 🚀 MULAI SEKARANG

1. **Server sudah running**: http://127.0.0.1:8000
2. **Login dengan salah satu akun**:
   - Admin: admin@example.com / password123
   - Petugas: petugas@example.com / password123
   - User: user@example.com / password123

---

## 📑 WORKFLOW STANDAR

### Workflow 1: Tambah Kategori Baru
```
Admin → Kategori → + Tambah Kategori → Isi form → Simpan ✅
```

### Workflow 2: Tambah Alat Baru
```
Admin → Alat → + Tambah Alat → Pilih Kategori → Isi Stok → Simpan ✅
```

### Workflow 3: Ajukan Peminjaman (User)
```
User → Peminjaman → + Ajukan → Pilih Alat → Isi Jumlah & Tanggal → Ajukan ✅
Status: Menunggu (pending approval)
```

### Workflow 4: Approve Peminjaman (Admin)
```
Admin → Peminjaman → (cari Menunggu) → Setuju ✅
Otomatis: Stok berkurang, Status → Disetujui
```

### Workflow 5: Terima Pengembalian (Admin)
```
Admin → Pengembalian → + Terima Pengembalian → Pilih Peminjaman → Isi Data → Simpan ✅
Otomatis: Stok bertambah, Status → Dikembalikan
```

---

## 🎯 FITUR UTAMA

| Fitur | Menu | User | Admin | Petugas |
|-------|------|------|-------|---------|
| Lihat Kategori | Kategori | - | ✅ | ✅ |
| Kelola Kategori | Kategori | - | ✅ | ✅ |
| Lihat Alat | Alat | ✅ | ✅ | ✅ |
| Kelola Alat | Alat | - | ✅ | ✅ |
| Ajukan Peminjaman | Peminjaman | ✅ | ✅ | ✅ |
| Lihat Peminjaman | Peminjaman | ✅ | ✅ | ✅ |
| Approve Peminjaman | Peminjaman | - | ✅ | ✅ |
| Terima Pengembalian | Pengembalian | - | ✅ | ✅ |

---

## 🔑 TOMBOL PENTING

| Tombol | Warna | Fungsi |
|--------|-------|--------|
| + Tambah | Biru | Create baru |
| Simpan | Biru | Submit form |
| Detail | Biru | Lihat detail |
| Edit | Kuning | Ubah data |
| Setuju | Hijau | Approve |
| Tolak | Merah | Reject |
| Hapus | Merah | Delete |
| Batal | Abu | Kembali |

---

## ⚠️ VALIDASI PENTING

### Kategori
- ❌ Nama harus unik
- ❌ Tidak bisa hapus jika ada alat

### Alat
- ❌ Harus pilih kategori
- ❌ Stok tidak boleh negatif
- ❌ No. Seri harus unik

### Peminjaman
- ❌ Jumlah tidak boleh > stok
- ❌ Tgl kembali harus after tgl pinjam
- ❌ Hanya bisa edit jika status "Menunggu"
- ❌ Hanya pembuat yang bisa edit/delete

### Pengembalian
- ❌ Jumlah dikembalikan ≤ jumlah dipinjam
- ❌ Hanya admin/petugas yang bisa

---

## 🏷️ STATUS PEMINJAMAN

| Status | Arti | Action |
|--------|------|--------|
| Menunggu | Menunggu approval | Approve/Reject |
| Disetujui | Sudah disetujui | Terima Return |
| Ditolak | Peminjaman ditolak | - |
| Dikembalikan | Sudah dikembalikan | - |

---

## 💾 STOK MANAGEMENT

```
APPROVAL:         RETURN:
Stok 5  ────────→ Stok 3
        Approve 2 Stok ←────────  Stok 5
        (decrease)   Return 2     (increase)
                     (restore)
```

---

## 🔓 ROLE PERMISSIONS

### Admin (Akses Semua)
- ✅ Kategori: CRUD
- ✅ Alat: CRUD
- ✅ Peminjaman: View All, Approve/Reject
- ✅ Pengembalian: CRUD
- ✅ User: CRUD
- ✅ Reports: Semua

### Petugas (Akses Terbatas)
- ✅ Kategori: CRUD
- ✅ Alat: CRUD
- ✅ Peminjaman: View All, Approve/Reject
- ✅ Pengembalian: CRUD
- ❌ User: Tidak bisa
- ✅ Reports: View only

### User (Hanya Peminjaman)
- ❌ Kategori: Tidak ada
- ✅ Alat: View only
- ✅ Peminjaman: CRUD milik sendiri
- ❌ Pengembalian: View only
- ❌ User: Tidak ada
- ✅ Reports: My Loans

---

## 🐛 TROUBLESHOOT UMUM

### Error "Unauthorized"
```
Penyebab: Belum login atau role tidak sesuai
Solusi: Login ulang dengan akun yang tepat
```

### Error "Validation failed"
```
Penyebab: Isian form tidak valid
Solusi: Baca error message, isi sesuai aturan
```

### Stok tidak berubah
```
Penyebab: Peminjaman belum diapprove
Solusi: Admin harus approve dulu sebelum pengembalian
```

### Tidak bisa edit peminjaman
```
Penyebab: Status sudah bukan "Menunggu" atau bukan pembuat
Solusi: Hanya bisa edit saat status "Menunggu" dan pembuat sendiri
```

---

## 📞 TROUBLESHOOT ADVANCED

### Server tidak mau start
```bash
# Clear cache
php artisan config:cache

# Clear views
php artisan view:clear

# Restart server
php artisan serve
```

### Database error
```bash
# Reset database
php artisan migrate:fresh --seed

# Check migrations
php artisan migrate:status
```

### Cache issue
```bash
# Clear all cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## 📊 USEFUL SHORTCUTS

| Aksi | Menu | Shortcut |
|------|------|----------|
| Lihat kategori | Kategori | Langsung tampil |
| Lihat alat | Alat | Langsung tampil |
| Lihat peminjaman saya | Peminjaman | Otomatis filter sendiri |
| Lihat semua peminjaman | Peminjaman (Admin) | Tampil semua |

---

## 📈 TIPS & TRICKS

1. **Stok Cepat**: Admin bisa ubah stok manual di menu Edit Alat
2. **Cek Stok**: Dropdown peminjaman otomatis filter alat dengan stok > 0
3. **Denda Otomatis**: Bisa langsung input denda saat terima pengembalian
4. **Filter Reports**: Gunakan tanggal untuk filter laporan
5. **Activity Log**: Semua aksi tercatat otomatis untuk audit

---

## 🎓 LEARNING PATH

### Pemula
1. Login sebagai Admin
2. Buat 1 Kategori baru
3. Buat 1 Alat baru
4. Login sebagai User
5. Ajukan 1 Peminjaman
6. Login Admin, Approve
7. Login Admin, Terima Return

### Intermediate
1. Test semua CRUD untuk kategori & alat
2. Test peminjaman workflow lengkap
3. Test authorization (buka as different user)
4. Test validation (submit form invalid)

### Advanced
1. Test edge cases (stok 0, jumlah > stok)
2. Check activity log
3. Generate reports
4. Test user management

---

## 🎯 CHECKLIST HARIAN

### Pagi
- [ ] Check peminjaman yang menunggu approval
- [ ] Check pengembalian yang perlu dicatat
- [ ] Check stok alat

### Sore
- [ ] Approve peminjaman yang pending
- [ ] Catat pengembalian alat
- [ ] Check activity log

### Akhir Hari
- [ ] Generate laporan peminjaman
- [ ] Generate laporan pengembalian
- [ ] Update daftar alat jika ada kerusakan

---

## 🌟 BEST PRACTICES

1. **Always Approve First** - Jangan terima return sebelum peminjaman diapprove
2. **Check Stok** - Pastikan stok cukup sebelum approve
3. **Record Carefully** - Catat kondisi alat dengan detail
4. **Use Denda** - Catat denda jika ada keterlambatan
5. **Keep Log** - Activity log otomatis, tapi catat catatan manual juga
6. **Backup Data** - Backup database secara berkala
7. **Update Status** - Pastikan status selalu akurat

---

## 📚 DOKUMENTASI LENGKAP

- **PANDUAN_PENGGUNAAN.md** - Panduan lengkap semua fitur
- **CRUD_FIXES_SUMMARY.md** - Ringkasan perbaikan yang dilakukan
- **CHECKLIST_VERIFIKASI.md** - Checklist verifikasi semua fitur
- **README.md** - Project overview
- **SETUP.md** - Setup instructions

---

## 🎉 APLIKASI SUDAH SIAP!

```
✅ Semua CRUD berfungsi
✅ Stock management bekerja
✅ Authorization lengkap
✅ Validation sempurna
✅ Logging terekam
✅ Error handling baik

Silakan gunakan aplikasi ini untuk mengelola peminjaman alat!
```

---

*Quick Reference v1.0 | 30 Januari 2026*
