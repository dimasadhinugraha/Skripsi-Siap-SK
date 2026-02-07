# Fitur Perpindahan Anggota Keluarga

## Overview
Fitur ini memungkinkan pengguna untuk mengajukan perpindahan anggota keluarga ke alamat/KK yang berbeda, dengan sistem persetujuan admin.

## Alur Proses

### 1. **Pengajuan Perpindahan (User)**
- User dapat mengajukan perpindahan anggota keluarga dari halaman detail anggota keluarga
- User mengisi:
  - Alamat tujuan perpindahan
  - Nomor KK tujuan (opsional)
  - Alasan perpindahan (opsional)
  - Dokumen pendukung (opsional)
- Status pengajuan: **Pending**
- Anggota keluarga **tetap terlihat** dalam daftar dengan badge "Perpindahan Pending"

### 2. **Review Admin**
- Admin dapat melihat semua pengajuan perpindahan di menu "Persetujuan Perpindahan"
- Admin dapat melihat detail lengkap pengajuan termasuk:
  - Data anggota keluarga
  - Data pengaju
  - Alamat tujuan
  - Dokumen pendukung
  - Timeline pengajuan

### 3. **Persetujuan (Approve)**
- Admin menyetujui pengajuan perpindahan
- Sistem otomatis:
  - Mengubah status pengajuan menjadi **Approved**
  - **Soft delete**: Mengubah `is_active = false` pada anggota keluarga (dipindahkan)
  - Mengirim **notifikasi email dan database** ke pengaju
  - Mencatat admin yang menyetujui dan waktu persetujuan
- Anggota keluarga **hilang dari daftar** keluarga asal

### 4. **Penolakan (Reject)**
- Admin menolak pengajuan perpindahan
- Admin dapat memberikan alasan penolakan
- Sistem otomatis:
  - Mengubah status pengajuan menjadi **Rejected**
  - Mengirim **notifikasi email dan database** ke pengaju (termasuk alasan penolakan)
  - Mencatat admin yang menolak dan waktu penolakan
- Anggota keluarga **tetap dalam keluarga asal** (tidak ada perubahan)

## Fitur Utama

### ✅ **Untuk User:**
1. **Ajukan Perpindahan**
   - Dari halaman detail anggota keluarga
   - Route: `family-members/{id}/transfer-requests/create`

2. **Lihat Status Pengajuan**
   - Badge "Perpindahan Pending" di halaman index & detail anggota keluarga
   - Detail pengajuan di halaman transfer request

3. **Riwayat Pengajuan**
   - Melihat semua pengajuan perpindahan (pending, approved, rejected)
   - Route: `transfer-requests`

4. **Notifikasi**
   - Email & notifikasi database saat pengajuan disetujui/ditolak
   - Termasuk alasan jika ditolak

### ✅ **Untuk Admin:**
1. **Dashboard Perpindahan**
   - Statistik: Total, Pending, Approved, Rejected
   - Tabel list semua pengajuan
   - Route: `admin/transfer-requests`

2. **Detail Pengajuan**
   - Informasi lengkap anggota keluarga
   - Detail perpindahan (alamat tujuan, KK tujuan, alasan)
   - Dokumen pendukung
   - Timeline pengajuan
   - Route: `admin/transfer-requests/{id}`

3. **Approve/Reject**
   - Tombol approve dengan konfirmasi
   - Form reject dengan input alasan penolakan
   - Transaction-safe (menggunakan DB transaction)

## Database Schema

### Table: `transfer_requests`
```sql
- id (bigint, primary key)
- family_member_id (foreign key → family_members.id)
- requested_by (foreign key → users.id)
- to_address (string, nullable)
- to_kk_number (string, nullable)
- reason (text, nullable)
- supporting_document (string, nullable)
- status (enum: 'pending', 'approved', 'rejected')
- approved_by (foreign key → users.id, nullable)
- approved_at (timestamp, nullable)
- rejection_reason (text, nullable) ← NEW COLUMN
- created_at (timestamp)
- updated_at (timestamp)
```

## Models & Relationships

### TransferRequest Model
```php
// Relationships
- familyMember() → belongsTo(FamilyMember)
- requester() → belongsTo(User, 'requested_by')
- approver() → belongsTo(User, 'approved_by')

// Scopes
- pending()
- approved()
- rejected()

// Helper Methods
- isPending()
- isApproved()
- isRejected()
- getStatusLabelAttribute()
- getStatusBadgeColorAttribute()

// Constants
- STATUS_PENDING = 'pending'
- STATUS_APPROVED = 'approved'
- STATUS_REJECTED = 'rejected'
```

### FamilyMember Model (Updated)
```php
// New Relationships
- transferRequests() → hasMany(TransferRequest)
- pendingTransfer() → hasOne(TransferRequest)->where('status', 'pending')

// New Methods
- hasPendingTransfer() → boolean
- getPendingTransferAttribute() → TransferRequest|null
```

## Notifications

### 1. TransferApprovedNotification
- **Trigger**: Saat admin approve pengajuan
- **Channel**: Email + Database
- **Content**:
  - Nama & NIK anggota keluarga
  - Alamat tujuan
  - Link ke detail pengajuan

### 2. TransferRejectedNotification
- **Trigger**: Saat admin reject pengajuan
- **Channel**: Email + Database
- **Content**:
  - Nama & NIK anggota keluarga
  - Alamat tujuan
  - Alasan penolakan (jika ada)
  - Link ke detail pengajuan

## Routes

### User Routes (authenticated + verified)
```php
GET  /family-members/{familyMember}/transfer-requests/create
POST /family-members/{familyMember}/transfer-requests
GET  /transfer-requests (index)
GET  /transfer-requests/{transferRequest} (show)
```

### Admin Routes (admin only)
```php
GET   /admin/transfer-requests (index)
GET   /admin/transfer-requests/{transferRequest} (show)
PATCH /admin/transfer-requests/{transferRequest}/approve
PATCH /admin/transfer-requests/{transferRequest}/reject
```

## Controllers

### User: TransferRequestController
- `index()` - List pengajuan user
- `create($familyMember)` - Form pengajuan
- `store($request, $familyMember)` - Submit pengajuan
- `show($transferRequest)` - Detail pengajuan

### Admin: TransferManagementController
- `index()` - Dashboard & list semua pengajuan
- `show($transferRequest)` - Detail pengajuan
- `approve($request, $transferRequest)` - Approve dengan DB transaction
- `reject($request, $transferRequest)` - Reject dengan alasan

## Views

### User Views
1. `transfer-requests/create.blade.php` - Form pengajuan
2. `transfer-requests/index.blade.php` - List pengajuan user
3. `transfer-requests/show.blade.php` - Detail pengajuan user
4. `family-members/show.blade.php` - Updated dengan badge pending transfer
5. `family-members/index.blade.php` - Updated dengan indicator pending transfer

### Admin Views
1. `admin/transfer-requests/index.blade.php` - Dashboard perpindahan
2. `admin/transfer-requests/show.blade.php` - Detail & action buttons

## UI/UX Features

### Indicators
- **Badge Warning** di card anggota keluarga saat ada pending transfer
- **Alert Warning** di halaman detail anggota keluarga
- **Status Badge** dengan color coding:
  - 🟡 Pending → Yellow
  - 🟢 Approved → Green
  - 🔴 Rejected → Red

### Safety Features
- **Konfirmasi** sebelum approve (dengan warning message)
- **Modal form** untuk reject dengan input alasan
- **Transaction-safe** approve/reject process
- **Validation** untuk input data

## Technical Details

### Soft Delete Implementation
- Saat approved: `family_members.is_active = false`
- Anggota keluarga tidak benar-benar dihapus dari database
- Tetap bisa di-query untuk keperluan audit/history
- Query normal menggunakan scope `active()` untuk filter `is_active = true`

### Transaction Safety
```php
DB::beginTransaction();
try {
    // Update transfer request
    // Update family member
    // Send notification
    DB::commit();
} catch (\Exception $e) {
    DB::rollBack();
    return error;
}
```

### Email Queue
- Notifikasi menggunakan `ShouldQueue` interface
- Email dikirim secara asynchronous
- Tidak menghambat response time

## Migration

### Migration Baru
```bash
php artisan make:migration add_rejection_reason_to_transfer_requests_table
```

File: `2026_01_12_125557_add_rejection_reason_to_transfer_requests_table.php`

Menambahkan kolom:
- `rejection_reason` (text, nullable)

Run migration:
```bash
php artisan migrate
```

## Testing Scenarios

### Scenario 1: Approve Transfer
1. User ajukan perpindahan
2. Anggota keluarga terlihat dengan badge "Perpindahan Pending"
3. Admin approve
4. Anggota keluarga hilang dari list user
5. User terima notifikasi approval

### Scenario 2: Reject Transfer
1. User ajukan perpindahan
2. Admin reject dengan alasan
3. Anggota keluarga tetap dalam list user
4. Badge "Perpindahan Pending" hilang
5. User terima notifikasi rejection dengan alasan

### Scenario 3: Multiple Pending
1. User ajukan perpindahan untuk anggota A (pending)
2. User tidak bisa ajukan perpindahan lagi untuk anggota A sampai pending pertama selesai
3. User bisa ajukan perpindahan untuk anggota B (berbeda)

## Future Enhancements (Opsional)

1. **Approval History**: Log semua approval/rejection
2. **Bulk Approve/Reject**: Approve/reject multiple pengajuan sekaligus
3. **Auto-approval**: Untuk kasus tertentu (misal: pindah dalam 1 RT/RW)
4. **Transfer to Specific Family**: Langsung pindah ke KK tujuan yang spesifik
5. **Reversal**: Kembalikan anggota keluarga jika ada kesalahan
6. **Export Report**: Export data perpindahan per periode

## Notes

- Anggota keluarga yang sedang pending transfer **tetap bisa digunakan** untuk pengajuan surat
- Anggota keluarga yang sudah approved transfer **tidak bisa digunakan** lagi (karena sudah dipindahkan)
- Sistem menggunakan **soft delete** sehingga data tetap tersimpan untuk audit trail
- Notifikasi dikirim otomatis via email dan database notification

---

**Last Updated**: January 12, 2026
**Version**: 1.0
