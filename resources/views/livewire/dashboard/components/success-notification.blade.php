@if($showSuccessNotification)
<!-- Success Notification -->
<div class="fixed z-50 top-4 right-4 animate-slide-up">
    <div class="flex items-center px-6 py-4 text-white rounded-lg shadow-lg bg-success-500">
        <i class="mr-3 text-xl fas fa-check-circle"></i>
        <div>
            <p class="font-semibold">{{ $successMessage }}</p>
            <p class="text-sm opacity-90">Data Anda sedang diverifikasi oleh admin</p>
        </div>
    </div>
</div>
@endif
