# Status Card Update - Dashboard

## Perubahan Status Card

Status card di dashboard sekarang menampilkan 4 kondisi berbeda berdasarkan status submission terbaru:

### 1. **Menunggu Verifikasi** (Pending)
- **Warna**: Amber (kuning) dengan animasi pulse
- **Icon**: Clock (jam)
- **Kondisi**: Ada submission dengan status `pending`
- **Text**: "Menunggu Verifikasi"

### 2. **Perlu Perbaikan** (Rejected)
- **Warna**: Red (merah)
- **Icon**: Exclamation Circle
- **Kondisi**: Ada submission dengan status `rejected`
- **Text**: "Perlu Perbaikan"

### 3. **Telah Diperbarui** (Approved)
- **Warna**: Green (hijau)
- **Icon**: Check
- **Kondisi**: Ada submission dengan status `approved`
- **Text**: "Telah Diperbarui"

### 4. **Terverifikasi** (Default)
- **Warna**: Green (hijau)
- **Icon**: Check
- **Kondisi**: Tidak ada submission atau belum pernah update
- **Text**: "Terverifikasi"

## Implementasi

### DashboardNew.php

#### Properties Baru:
```php
public $personalDataSubmission = null;
public $workDataSubmission = null;
public $documentsSubmission = null;
```

#### Method Baru:
```php
protected function loadSubmissionStatuses(): void
{
    // Get latest submission for personal_data
    $this->personalDataSubmission = ProfileSubmission::where('user_id', Auth::id())
        ->where('type', 'profile_update')
        ->whereJsonContains('data->update_type', 'personal_data')
        ->latest('submitted_at')
        ->first();

    // Get latest submission for work_data
    $this->workDataSubmission = ProfileSubmission::where('user_id', Auth::id())
        ->where('type', 'profile_update')
        ->whereJsonContains('data->update_type', 'work_data')
        ->latest('submitted_at')
        ->first();

    // Get latest submission for documents
    $this->documentsSubmission = ProfileSubmission::where('user_id', Auth::id())
        ->where('type', 'profile_update')
        ->whereJsonContains('data->update_type', 'documents')
        ->latest('submitted_at')
        ->first();
}
```

### Blade View Update

Setiap card (Data Pribadi, Data Pekerjaan, Dokumen) sekarang menggunakan logika yang sama:

```blade
@if($personalDataSubmission)
    @if($personalDataSubmission->status === 'pending')
        <span class="px-3 py-1 bg-amber-500 text-white text-xs rounded-full animate-pulse">
            <i class="fas fa-clock mr-1"></i>
            Menunggu Verifikasi
        </span>
    @elseif($personalDataSubmission->status === 'rejected')
        <span class="px-3 py-1 bg-red-500 text-white text-xs rounded-full">
            <i class="fas fa-exclamation-circle mr-1"></i>
            Perlu Perbaikan
        </span>
    @elseif($personalDataSubmission->status === 'approved')
        <span class="px-3 py-1 bg-green-500 text-white text-xs rounded-full">
            <i class="fas fa-check mr-1"></i>
            Telah Diperbarui
        </span>
    @endif
@else
    <span class="px-3 py-1 bg-green-500 text-white text-xs rounded-full">
        <i class="fas fa-check mr-1"></i>
        Terverifikasi
    </span>
@endif
```

## Auto-Refresh Status

Status card akan otomatis di-refresh setelah user melakukan update:

```php
protected function handleActionResult(array $result): void
{
    $this->successMessage = $result['message'];
    $this->showSuccessNotification = true;

    if ($result['success']) {
        $this->activeModal = null;
        
        // Reload submission statuses to update card status badges
        $this->loadSubmissionStatuses();
        
        $this->dispatch('refresh');
    }
}
```

## User Experience Flow

### Scenario 1: User Submit Update
1. User mengisi form update (Data Pribadi, Data Pekerjaan, atau Dokumen)
2. User klik submit
3. Status card berubah menjadi **"Menunggu Verifikasi"** (amber, animate-pulse)
4. User menunggu admin verifikasi

### Scenario 2: Admin Approve
1. Admin menyetujui submission
2. Status berubah menjadi **"Telah Diperbarui"** (green)
3. Data sudah diperbarui di sistem

### Scenario 3: Admin Reject
1. Admin menolak submission dengan alasan
2. Status berubah menjadi **"Perlu Perbaikan"** (red)
3. User perlu memperbaiki data sesuai catatan admin
4. User submit ulang
5. Kembali ke status **"Menunggu Verifikasi"**

## Database Query

Query menggunakan `whereJsonContains` untuk mencari submission berdasarkan `update_type` di field JSON `data`:

```php
ProfileSubmission::where('user_id', Auth::id())
    ->where('type', 'profile_update')
    ->whereJsonContains('data->update_type', 'personal_data')
    ->latest('submitted_at')
    ->first();
```

Ini memastikan setiap card menampilkan status dari submission terbaru untuk tipe update tersebut.

## Benefits

✅ **Jelas dan Informatif**: User tahu persis status setiap bagian data mereka
✅ **Visual Feedback**: Warna dan animasi memudahkan identifikasi status
✅ **Granular**: Setiap bagian (personal, work, documents) punya status independen
✅ **Real-time**: Status otomatis update setelah submit
✅ **User-Friendly**: Text yang mudah dipahami untuk setiap kondisi
