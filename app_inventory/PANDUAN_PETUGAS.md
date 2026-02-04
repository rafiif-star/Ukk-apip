# Panduan Fitur Petugas (Staff)

## Daftar Isi
1. [Akses Dashboard Petugas](#akses-dashboard-petugas)
2. [Fitur Persetujuan Peminjaman](#fitur-persetujuan-peminjaman)
3. [Fitur Pemantauan Pengembalian](#fitur-pemantauan-pengembalian)
4. [Fitur Laporan](#fitur-laporan)
5. [Panduan Penggunaan](#panduan-penggunaan)

---

## Akses Dashboard Petugas

### Cara Login
1. Buka aplikasi dan masuk dengan akun petugas
2. Email: Pastikan sudah terdaftar dengan role "petugas"
3. Password: Sesuai password yang ditetapkan
4. Setelah login, otomatis diarahkan ke **Dashboard Petugas**

### Menu Utama Dashboard
Terdapat 3 bagian utama di dashboard:

#### 1. **Statistik Ringkas**
- **Peminjaman Menunggu** - Jumlah peminjaman yang belum diproses
- **Peminjaman Disetujui** - Jumlah peminjaman yang telah disetujui
- **Pengembalian Menunggu** - Jumlah pengembalian yang belum diterima
- **Denda Hari Ini** - Total denda yang terkumpul hari ini

#### 2. **Menu Cepat**
- **Persetujuan Peminjaman** - Buka halaman persetujuan
- **Terima Pengembalian** - Buka halaman pengembalian
- **Laporan Statistik** - Buka laporan harian

#### 3. **Daftar Terbaru**
- Peminjaman 5 terbaru yang menunggu persetujuan
- Pengembalian 5 terbaru yang menunggu diterima

---

## Fitur Persetujuan Peminjaman

### URL Route
```
GET/POST /petugas/persetujuan
GET/POST /petugas/persetujuan/{peminjaman}
POST /petugas/persetujuan/{peminjaman}/approve
POST /petugas/persetujuan/{peminjaman}/reject
```

### Alur Kerja

#### 1. **Halaman Daftar Peminjaman**
Akses: Menu Cepat > "Persetujuan Peminjaman" atau `/petugas/persetujuan`

Fitur:
- Filter berdasarkan status (Menunggu, Disetujui, Ditolak)
- Tampilan table (desktop) dan cards (mobile)
- Tombol "Detail" untuk melihat informasi lengkap

#### 2. **Halaman Detail Peminjaman**
Menampilkan:
- Informasi lengkap peminjam (nama, email, telepon, ID)
- Detail alat yang dipinjam
- Informasi peminjaman (tanggal, jumlah, rencana kembali)
- Status saat ini

#### 3. **Aksi Persetujuan**
Dua pilihan tindakan:

**a) Setujui Peminjaman**
- Klik tombol "✓ Setujui Peminjaman"
- Sistem akan:
  - Mengubah status menjadi "Disetujui"
  - Mengurangi stok alat
  - Catat nama petugas yang menyetujui
  - Buat log aktivitas

**b) Tolak Peminjaman**
- Klik tombol "✗ Tolak Peminjaman"
- Masukkan alasan penolakan (opsional)
- Klik "Tolak Peminjaman"
- Sistem akan:
  - Mengubah status menjadi "Ditolak"
  - Menyimpan alasan penolakan
  - Buat log aktivitas

### Validasi
- Stok alat harus cukup untuk approval
- Peminjaman hanya bisa diproses jika status "Menunggu"
- Setelah diproses, status tidak bisa diubah

---

## Fitur Pemantauan Pengembalian

### URL Route
```
GET /petugas/pengembalian
GET /petugas/pengembalian/{pengembalian}
POST /petugas/pengembalian/{pengembalian}/terima
```

### Alur Kerja

#### 1. **Halaman Daftar Pengembalian**
Akses: Menu Cepat > "Terima Pengembalian" atau `/petugas/pengembalian`

Fitur:
- Filter: "Menunggu Diterima" dan "Sudah Diterima"
- Tampilan table (desktop) dan cards (mobile)
- Menampilkan kondisi alat dan denda
- Tombol aksi untuk setiap pengembalian

#### 2. **Halaman Terima Pengembalian**
Menampilkan:
- Informasi peminjam
- Detail alat yang dikembalikan
- Periode peminjaman (tanggal pinjam, rencana kembali)

#### 3. **Form Penerimaan**
Field yang harus diisi:

| Field | Tipe | Keterangan |
|-------|------|-----------|
| Jumlah Dikembalikan | Number | Jumlah alat yang dikembalikan |
| Kondisi Alat | Select | Baik / Rusak Ringan / Rusak Berat |
| Denda (Rp) | Number | Nilai denda jika ada kerusakan (opsional) |
| Catatan | Text | Catatan tambahan (opsional) |

#### 4. **Proses Penerimaan**
Setelah mengisi form dan klik "✓ Terima Pengembalian":
- Status pengembalian berubah menjadi "Diterima"
- Stok alat bertambah sesuai jumlah dikembalikan
- Denda disimpan jika ada
- Peminjaman status berubah menjadi "Dikembalikan"
- Log aktivitas dibuat

### Kondisi Alat
1. **Baik** - Alat dalam kondisi normal, tidak ada denda
2. **Rusak Ringan** - Ada kerusakan kecil, biasanya ada denda
3. **Rusak Berat** - Ada kerusakan signifikan atau tidak berfungsi

---

## Fitur Laporan

### 1. Laporan Peminjaman
**Route:** `/petugas/laporan/peminjaman`

Fitur:
- Filter berdasarkan Status (Menunggu, Disetujui, Ditolak, Dikembalikan)
- Filter berdasarkan Range Tanggal
- Tampilan tabel dengan data lengkap peminjaman
- Responsif (desktop dan mobile)

Data yang ditampilkan:
- Nama peminjam
- Nama alat
- Jumlah
- Tanggal peminjaman
- Tanggal rencana kembali
- Status

### 2. Laporan Pengembalian
**Route:** `/petugas/laporan/pengembalian`

Fitur:
- Filter berdasarkan Kondisi Alat (Baik, Rusak Ringan, Rusak Berat)
- Filter berdasarkan Range Tanggal
- Tampilan tabel dengan ringkasan denda
- Responsif (desktop dan mobile)

Data yang ditampilkan:
- Nama peminjam
- Nama alat
- Tanggal pengembalian
- Kondisi alat
- Jumlah denda
- Nama petugas yang menerima

### 3. Laporan Statistik Harian
**Route:** `/petugas/laporan/statistik`

Menampilkan:

**Statistik Hari Ini:**
- Total peminjaman ajuan
- Peminjaman disetujui
- Peminjaman ditolak
- Total pengembalian
- Total denda

**Grafik Bulanan:**
- Peminjaman per hari dalam bulan ini
- Kondisi pengembalian (Baik, Rusak Ringan, Rusak Berat) dalam bulan ini

---

## Panduan Penggunaan

### Skenario 1: Menyetujui Peminjaman
1. Login sebagai petugas
2. Di dashboard, klik "Persetujuan Peminjaman"
3. Lihat daftar peminjaman "Menunggu"
4. Klik "Detail" pada peminjaman yang ingin diproses
5. Baca informasi lengkap (peminjam, alat, tanggal)
6. Pastikan stok alat mencukupi
7. Klik "✓ Setujui Peminjaman"
8. Konfirmasi di halaman daftar bahwa status berubah menjadi "Disetujui"

### Skenario 2: Menolak Peminjaman
1. Login sebagai petugas
2. Buka Persetujuan Peminjaman
3. Klik "Detail" pada peminjaman yang akan ditolak
4. Masukkan alasan di field "Keterangan Penolakan"
5. Klik "✗ Tolak Peminjaman"
6. Konfirmasi keputusan
7. Status berubah menjadi "Ditolak"

### Skenario 3: Menerima Pengembalian
1. Login sebagai petugas
2. Klik "Terima Pengembalian" di dashboard
3. Lihat daftar "Menunggu Diterima"
4. Klik "Terima Sekarang" atau "Lihat Detail"
5. Masukkan:
   - Jumlah yang dikembalikan
   - Kondisi alat (Baik/Rusak Ringan/Rusak Berat)
   - Denda jika ada (opsional)
   - Catatan (opsional)
6. Klik "✓ Terima Pengembalian"
7. Stok alat otomatis bertambah dan status berubah

### Skenario 4: Melihat Laporan
1. Login sebagai petugas
2. Klik "Laporan Statistik" atau akses dari menu
3. Untuk laporan spesifik:
   - **Peminjaman:** Filter status dan tanggal, lihat tabel
   - **Pengembalian:** Filter kondisi dan tanggal, lihat total denda
   - **Statistik:** Lihat ringkasan hari ini dan grafik bulanan

---

## Tips & Trik

### Efisiensi
- Proses peminjaman menunggu setiap hari untuk menghindari ketertinggalan
- Terima pengembalian dengan segera untuk akurasi stok
- Periksa laporan statistik untuk analisis tren peminjaman

### Validasi Penting
- Selalu cek stok sebelum menyetujui peminjaman
- Pastikan data peminjam lengkap dan valid
- Catat kondisi alat dengan jujur saat pengembalian
- Tentukan denda dengan adil sesuai tingkat kerusakan

### Troubleshooting
- **Tidak bisa akses dashboard:** Pastikan role akun Anda adalah "petugas"
- **Stok tidak berkurang:** Refresh halaman atau periksa log aktivitas
- **Form tidak bisa dikirim:** Pastikan semua field yang wajib sudah diisi

---

## Kontak & Support

Jika mengalami kendala atau pertanyaan:
- Hubungi admin sistem
- Periksa bagian Laporan Aktivitas untuk history perubahan
- Lihat dokumentasi FAQ (jika tersedia)

---

*Dokumentasi ini berlaku untuk versi aplikasi saat ini. Update terbaru akan diinformasikan melalui sistem notifikasi.*
