# 🛣️ ROUTE & API DOCUMENTATION

## Authentication Routes

### Login/Register (Public)
```
GET  /              → Home page
GET  /login         → Login form
POST /login         → Process login
GET  /register      → Register form
POST /register      → Process registration
POST /logout        → Logout
```

---

## Dashboard

```
GET  /dashboard     → Main dashboard (authenticated)
```

**Permissions**: All authenticated users

**Data**:
- Total alat count
- Total kategori count
- Peminjaman menunggu count
- Peminjaman aktif count
- Latest alat list

---

## User Management (Admin Only)

### List Users
```
GET  /users
```
- Pagination: 10 items per page
- Response: List of all users dengan role, email, telepon

### Create User
```
GET  /users/create      → Form
POST /users             → Store user
```

**Fields**:
- name (required)
- email (required, unique)
- no_identitas (optional)
- telepon (optional)
- role (required: admin/user)
- password (required, min 8)
- password_confirmation

### Edit User
```
GET  /users/{id}/edit   → Form
PUT  /users/{id}        → Update user
```

**Updatable fields**:
- name
- email
- no_identitas
- telepon
- role

### View User
```
GET  /users/{id}        → User detail
```

### Delete User
```
DELETE /users/{id}      → Delete user
```

---

## Alat Management

### List Alat
```
GET  /alat
```
- Pagination: 10 items per page
- Include: kategori relationship
- Accessible by: All authenticated users

### Create Alat (Admin Only)
```
GET  /alat/create       → Form
POST /alat              → Store alat
```

**Fields**:
- nama_alat (required)
- id_kategori (required)
- stok (required, int, min 0)
- deskripsi (optional)
- no_seri (optional, unique)
- kondisi (required: baik/rusak/hilang)

### Edit Alat (Admin Only)
```
GET  /alat/{id}/edit    → Form
PUT  /alat/{id}         → Update alat
```

### View Alat Detail
```
GET  /alat/{id}         → Alat detail
```
- Accessible by: All authenticated users

### Delete Alat (Admin Only)
```
DELETE /alat/{id}       → Delete alat
```

---

## Kategori Management

### List Kategori
```
GET  /kategori
```
- Pagination: 10 items per page
- Accessible by: All authenticated users

### Create Kategori (Admin Only)
```
GET  /kategori/create   → Form
POST /kategori          → Store kategori
```

**Fields**:
- nama_kategori (required, unique)
- deskripsi (optional)

### Edit Kategori (Admin Only)
```
GET  /kategori/{id}/edit → Form
PUT  /kategori/{id}      → Update kategori
```

### View Kategori Detail
```
GET  /kategori/{id}     → Kategori + related alat
```

### Delete Kategori (Admin Only)
```
DELETE /kategori/{id}   → Delete kategori
```

---

## Peminjaman Management

### List Peminjaman
```
GET  /peminjaman
```

**Authorization**:
- User: Lihat peminjaman sendiri
- Admin: Lihat semua peminjaman

**Pagination**: 10 items per page

**Relations**: user, alat, approver

### Create Peminjaman (User)
```
GET  /peminjaman/create     → Form
POST /peminjaman            → Store peminjaman
```

**Fields**:
- id_alat (required, exists)
- jumlah (required, int, min 1)
- tgl_peminjaman (required, date)
- tgl_rencana_kembali (required, date, after tgl_peminjaman)
- keterangan (optional)

**Business Logic**:
- Validasi stok >= jumlah yang diminta
- Status default: 'menunggu'
- Trigger activity log: CREATE

### Edit Peminjaman (User, only if status = 'menunggu')
```
GET  /peminjaman/{id}/edit  → Form
PUT  /peminjaman/{id}       → Update peminjaman
```

**Updatable fields**:
- jumlah
- tgl_rencana_kembali
- keterangan

### View Peminjaman Detail
```
GET  /peminjaman/{id}       → Peminjaman detail + pengembalian info
```

**Authorization**: User bisa lihat sendiri, Admin lihat semua

### Delete Peminjaman (User, only if status = 'menunggu')
```
DELETE /peminjaman/{id}     → Delete peminjaman
```

### Approve Peminjaman (Admin Only)
```
POST /peminjaman/{id}/approve
```

**Business Logic**:
- Set status: 'disetujui'
- Set disetujui_oleh: current admin id
- Kurangi stok alat
- Trigger activity log: APPROVE

### Reject Peminjaman (Admin Only)
```
POST /peminjaman/{id}/reject
```

**Fields**:
- keterangan (optional)

**Business Logic**:
- Set status: 'ditolak'
- Trigger activity log: REJECT

---

## Pengembalian Management

### List Pengembalian
```
GET  /pengembalian
```
- Pagination: 10 items per page
- Include: peminjaman.user, peminjaman.alat, penerima
- Accessible by: Admin only

### Create Pengembalian (Admin Only)
```
GET  /pengembalian/create   → Form
POST /pengembalian          → Store pengembalian
```

**Fields**:
- id_peminjaman (required, exists)
- tgl_pengembalian (required, date)
- jumlah_dikembalikan (required, int, min 1)
- kondisi_alat (required: baik/rusak_ringan/rusak_berat)
- catatan (optional)
- denda (optional, int, min 0)
- keterangan_denda (optional)

**Validation**:
- jumlah_dikembalikan <= jumlah peminjaman
- peminjaman harus status 'disetujui'

**Business Logic**:
- Increment stok alat by jumlah_dikembalikan
- Update peminjaman status to 'dikembalikan' jika jumlah sama
- Set diterima_oleh: current admin id
- Trigger activity log: CREATE

### Edit Pengembalian (Admin Only)
```
GET  /pengembalian/{id}/edit → Form
PUT  /pengembalian/{id}      → Update pengembalian
```

**Updatable fields**:
- kondisi_alat
- catatan
- denda
- keterangan_denda

### View Pengembalian Detail
```
GET  /pengembalian/{id}     → Detail pengembalian + peminjaman info
```

---

## Reports

### Activity Log (Admin Only)
```
GET  /reports/aktifitas-log
```
- Pagination: 20 items per page
- Include: user relationship
- Order by: created_at DESC

### Peminjaman Report (Admin Only)
```
GET  /reports/peminjaman
```

**Query Parameters**:
- status: optional (menunggu/disetujui/ditolak/dikembalikan)
- dari_tanggal: optional (date)
- sampai_tanggal: optional (date)

**Output**:
- Table dengan filter options
- Export PDF button

### Print Peminjaman Report (Admin Only)
```
POST /reports/peminjaman/print
```
- Export laporan ke PDF
- Berdasarkan filter query params

### Pengembalian Report (Admin Only)
```
GET  /reports/pengembalian
```

**Query Parameters**:
- kondisi: optional (baik/rusak_ringan/rusak_berat)
- dari_tanggal: optional (date)
- sampai_tanggal: optional (date)

### Print Pengembalian Report (Admin Only)
```
POST /reports/pengembalian/print
```
- Export laporan ke PDF
- Berdasarkan filter query params

### My Loans (Authenticated Users)
```
GET  /reports/my-loans
```
- Pagination: 10 items per page
- Include: alat relationship
- Filter: current user peminjamans

---

## Profile Routes

### Edit Profile
```
GET  /profile              → Edit form
PATCH /profile             → Update profile
DELETE /profile            → Delete account
```

---

## HTTP Status Codes

| Code | Meaning |
|------|---------|
| 200  | OK - Success |
| 201  | Created - Resource created |
| 302  | Redirect - After successful action |
| 400  | Bad Request - Validation error |
| 401  | Unauthorized - Not authenticated |
| 403  | Forbidden - Not authorized |
| 404  | Not Found - Resource not found |
| 422  | Unprocessable Entity - Validation failed |
| 500  | Server Error |

---

## Response Format

### Success Response (List)
```json
{
  "data": [
    {
      "id": 1,
      "name": "...",
      "...": "..."
    }
  ],
  "pagination": {
    "total": 100,
    "per_page": 10,
    "current_page": 1
  }
}
```

### Success Response (Single)
```json
{
  "id": 1,
  "name": "...",
  "...": "..."
}
```

### Error Response
```json
{
  "message": "Error message",
  "errors": {
    "field_name": ["Error description"]
  }
}
```

---

## Middleware & Guards

### Authentication
```php
middleware('auth')
```
- All authenticated users
- Redirects to login if not authenticated

### Admin Role Check
```php
middleware('admin')
```
- Only users with role = 'admin'
- Returns 403 if not admin

### Verified Email (Optional)
```php
middleware('verified')
```
- Only for routes requiring verified email

---

## Rate Limiting (Optional Future)

Currently no rate limiting implemented, but can be added with:
```php
Route::middleware('throttle:60,1')->group(function () {
    // Routes
});
```

---

## CORS (If API Usage)

Not needed for web application, but can be configured in `config/cors.php` for API access.

---

## Caching (Optional Future)

Cache headers can be added for GET requests:
```php
Route::get('/alat', [AlatController::class, 'index'])
    ->middleware('cache.headers:public;max_age=3600');
```

---

## Pagination

Default pagination:
- Page size: 10 items (configurable in controller)
- Uses Tailwind CSS styling
- Includes: First, Previous, Next, Last buttons
- Query param: `?page=1`

---

## Form Validation Rules

### Peminjaman Create/Update
```
id_alat          => required|exists:alat,id_alat
jumlah           => required|integer|min:1
tgl_peminjaman   => required|date
tgl_rencana_kembali => required|date|after:tgl_peminjaman
keterangan       => nullable|string
```

### Pengembalian Create/Update
```
id_peminjaman    => required|exists:peminjaman,id_peminjaman
tgl_pengembalian => required|date
jumlah_dikembalikan => required|integer|min:1
kondisi_alat     => required|in:baik,rusak_ringan,rusak_berat
denda            => nullable|integer|min:0
```

---

## Activity Logging

Setiap action berikut di-log:
```
CREATE - INSERT data baru
UPDATE - Ubah data existing
DELETE - Hapus data
APPROVE - Setujui peminjaman
REJECT  - Tolak peminjaman
```

Log data:
- user_id (who)
- aksi (what)
- modul (which entity)
- deskripsi (description)
- ip_address (where)
- user_agent (browser info)
- created_at (when)

---

## Authorization Policies

### Peminjaman Policy
```php
view($user, $peminjaman)     // User lihat sendiri, admin lihat semua
update($user, $peminjaman)   // User edit own jika status 'menunggu'
delete($user, $peminjaman)   // User hapus own jika status 'menunggu'
approve($user, $peminjaman)  // Hanya admin
```

---

**Last Updated: 30 Januari 2024**
