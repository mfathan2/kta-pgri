# Sistem Keanggotaan PGRI - Flow Lengkap

## Ringkasan
Sistem ini mengimplementasikan flow lengkap untuk member PGRI, dari registrasi hingga akses dashboard dengan verifikasi profil bertahap.

## Flow Aplikasi

### 1. Registrasi & Login
- User melakukan registrasi melalui `/daftar`
- Login melalui `/masuk` menggunakan NPA atau Email

### 2. Cek Status Profil (Middleware)
Setelah login, middleware `CheckProfileStatus` akan mengecek:

```
┌─────────────────────────────────────────────┐
│         User Login Berhasil                 │
└──────────────────┬──────────────────────────┘
                   │
                   ▼
        ┌──────────────────────┐
        │  Cek Role User       │
        └──────┬───────────────┘
               │
     ┌─────────┴──────────┐
     │                    │
     ▼                    ▼
┌─────────┐         ┌──────────────┐
│ Admin   │         │ Member       │
│(Skip)   │         │(Lanjut Cek)  │
└────┬────┘         └──────┬───────┘
     │                     │
     ▼                     ▼
  Dashboard     ┌────────────────────────┐
                │ Cek Profile Submission │
                └────────┬───────────────┘
                         │
         ┌───────────────┼───────────────┐
         │               │               │
         ▼               ▼               ▼
    ┌────────┐     ┌─────────┐    ┌──────────┐
    │ Kosong │     │ Pending │    │ Rejected │
    │   /    │     │   /     │    │          │
    │Rejected│     │ Partial │    │          │
    └───┬────┘     └────┬────┘    └────┬─────┘
        │               │              │
        ▼               ▼              ▼
 /profile/      /profile/status/  /profile/
  complete        pending          complete
```

### 3. Halaman Profile Complete (`/profile/complete`)
**Tujuan**: Member mengisi data profil lengkap

**Fitur**:
- Form 3 langkah (wizard):
  - Step 1: Data Pribadi (nama, NIK, alamat, dll)
  - Step 2: Data Pekerjaan (instansi, status, jenjang mengajar)
  - Step 3: Upload Dokumen (foto, KTP, ijazah)
- Validasi di setiap step
- Upload file dengan preview
- Data disimpan ke `profile_submissions` dengan status `pending`

**File Terkait**:
- `app/Livewire/ProfileComplete.php`
- `resources/views/livewire/profile-complete.blade.php`

### 4. Halaman Status Pending (`/profile/status/pending`)
**Tujuan**: Menampilkan status verifikasi sedang diproses

**Fitur**:
- Menampilkan nomor pengajuan
- Timeline verifikasi
- Estimasi waktu selesai (3-5 hari kerja)
- FAQ section

**File Terkait**:
- `app/Livewire/ProfileStatusPending.php`
- `resources/views/livewire/profile-status-pending.blade.php`

### 5. Halaman Status Rejected (`/profile/status/rejected`)
**Tujuan**: Menampilkan data ditolak dengan alasan

**Fitur**:
- Menampilkan alasan penolakan dari admin
- Tombol untuk kembali lengkapi data
- Tips perbaikan data

**File Terkait**:
- `app/Livewire/ProfileStatusRejected.php`
- `resources/views/livewire/profile-status-rejected.blade.php`

### 6. Dashboard (`/dashboard`)
**Akses**: Hanya jika status submission = `approved`

**Fitur**:
- Menampilkan data lengkap member
- Download KTA digital
- QR Code KTA
- Edit profil (akan membuat submission baru)

## Database Schema

### Table: `users`
```
id, name, email, password, npa, ...
```

### Table: `member_profiles`
```
id, user_id, nik, nama_lengkap, tmp_lhr, tgl_lhr,
jenis_kelamin, agama, gol_darah, alamat_ktp, hp, ...
```

### Table: `profile_submissions`
```
id, member_profile_id, user_id, payload (JSON), 
status (pending|approved|rejected|partial),
notes, submitted_at, processed_at, ...
```

Status:
- `pending`: Menunggu verifikasi
- `approved`: Disetujui, user dapat akses dashboard
- `rejected`: Ditolak, user harus lengkapi ulang
- `partial`: Disetujui sebagian, perlu verifikasi tambahan

### Table: `profile_submission_approvals`
```
id, profile_submission_id, approver_id,
action (approved|rejected|requested_changes),
level, comment, ...
```

## Model Methods

### User Model
```php
// Cek apakah user perlu lengkapi profil
$user->needsProfileCompletion(): bool

// Cek apakah ada submission pending
$user->hasSubmissionPending(): bool

// Cek apakah bisa akses dashboard
$user->canAccessDashboard(): bool

// Ambil status submission terakhir
$user->getProfileSubmissionStatus(): ?string
```

### ProfileSubmission Model
```php
$submission->isPending(): bool
$submission->isApproved(): bool
$submission->isRejected(): bool
$submission->getRejectionReason(): ?string
```

## Routes

### Public Routes
- `GET /` - Home page
- `GET /masuk` - Login page
- `POST /masuk` - Login action
- `GET /daftar` - Register page

### Protected Routes (Auth)
- `GET /profile/complete` - Form lengkapi data
- `GET /profile/status/pending` - Status menunggu verifikasi
- `GET /profile/status/rejected` - Status ditolak (sama dengan complete)

### Protected Routes (Auth + Profile Check)
- `GET /dashboard` - Dashboard member (hanya approved)
- `GET /profile/edit` - Edit profil member

## Middleware

### CheckProfileStatus
**File**: `app/Http/Middleware/CheckProfileStatus.php`

**Logika**:
1. Skip check untuk admin (super_admin role)
2. Skip check untuk route tertentu (profile.complete, profile.status.*, logout)
3. Jika belum ada submission atau rejected → redirect ke `/profile/complete`
4. Jika pending/partial → redirect ke `/profile/status/pending`
5. Jika approved → lanjutkan ke halaman tujuan

**Registered di**: `bootstrap/app.php` dengan alias `profile.check`

## Admin (Filament)

Admin dapat:
1. Melihat semua profile submissions
2. Approve/Reject submission
3. Memberikan notes/alasan reject
4. Melihat detail payload submission

## Testing

Untuk testing flow:

```bash
# 1. Register user baru
php artisan test --filter=RegisterTest

# 2. Login dan dicek redirect ke profile complete
php artisan test --filter=ProfileFlowTest

# 3. Submit data profil
php artisan test --filter=ProfileCompleteTest

# 4. Cek redirect ke status pending
php artisan test --filter=ProfileStatusTest

# 5. Admin approve submission
php artisan test --filter=AdminApprovalTest

# 6. User dapat akses dashboard
php artisan test --filter=DashboardAccessTest
```

## Cara Penggunaan

### Scenario 1: User Baru
1. Register → `/daftar`
2. Login → `/masuk`
3. Otomatis redirect ke `/profile/complete`
4. Isi form 3 step → Submit
5. Redirect ke `/profile/status/pending`
6. Tunggu admin approve
7. Setelah approved, akses `/dashboard`

### Scenario 2: Data Ditolak
1. User login
2. Cek submission terakhir = rejected
3. Redirect ke `/profile/complete`
4. Form auto-fill dengan data lama
5. Perbaiki data sesuai notes admin
6. Submit ulang
7. Kembali ke status pending

### Scenario 3: Admin Approve
1. Login ke Filament admin
2. Menu Profile Submissions
3. Pilih submission pending
4. Review data & dokumen
5. Klik Approve atau Reject
6. Jika reject, isi alasan di notes
7. User akan dapat notifikasi

## Konfigurasi

### Fortify Config (`config/fortify.php`)
```php
'home' => '/dashboard',  // Default redirect after login
```

### Middleware Registration (`bootstrap/app.php`)
```php
$middleware->alias([
    'profile.check' => \App\Http\Middleware\CheckProfileStatus::class,
]);
```

## File Upload

Dokumen disimpan di:
- `storage/app/public/documents/photos/` - Foto profil
- `storage/app/public/documents/ktp/` - Scan KTP
- `storage/app/public/documents/ijazah/` - Scan Ijazah

Jangan lupa jalankan:
```bash
php artisan storage:link
```

## Layout

- `components.layouts.app` - Layout untuk landing page
- `components.layouts.auth` - Layout untuk form (login, register, profile complete)
- `components.layouts.dashboard` - Layout untuk dashboard member

## Catatan Penting

1. **Middleware Order**: Middleware `profile.check` harus setelah `auth`
2. **Route Order**: Route profile.* harus sebelum dashboard
3. **File Upload**: Pastikan storage sudah di-link
4. **Roles**: User role `member` vs `super_admin` harus jelas
5. **Validation**: Semua input divalidasi di component Livewire

## Next Steps

1. Implementasi notifikasi email setelah approval/rejection
2. Implementasi multi-level approval jika diperlukan
3. Add history submissions untuk tracking
4. Implementasi download bukti pengajuan PDF
5. Add dashboard admin untuk statistik submissions
