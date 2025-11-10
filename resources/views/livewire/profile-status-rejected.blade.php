<div class="flex items-center justify-center min-h-screen p-4 bg-linear-to-br from-primary-50 via-white to-secondary-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="w-full max-w-4xl">
        <!-- Status Card -->
        <div class="overflow-hidden bg-white shadow-xl dark:bg-gray-800 rounded-2xl animate-fade-in">
            <div class="p-6 text-white bg-linear-to-r from-amber-400 to-orange-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="mb-2 text-2xl font-bold">Data Perlu Diperbaiki</h2>
                        <p class="opacity-90">Data keanggotaan Anda memerlukan perbaikan</p>
                    </div>
                    <div class="animate-float">
                        <i class="text-5xl fas fa-exclamation-triangle opacity-80"></i>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <!-- Status Badge -->
                <div class="flex items-center justify-center mb-8">
                    <div class="p-6 rounded-full bg-amber-100 dark:bg-amber-900/30 animate-pulse-slow">
                        <i class="text-4xl fas fa-redo-alt text-amber-600 dark:text-amber-400"></i>
                    </div>
                </div>

                <div class="mb-8 text-center">
                    <h3 class="mb-2 text-xl font-semibold text-gray-900 dark:text-white">Data Keanggotaan Ditolak</h3>
                    <p class="max-w-2xl mx-auto text-gray-600 dark:text-gray-400">
                        Maaf, data keanggotaan Anda tidak dapat diproses. Silakan periksa alasan penolakan di bawah ini
                        dan lengkapi data kembali dengan informasi yang benar.
                    </p>
                </div>

                <!-- Rejection Reason -->
                @if($rejectionReason)
                <div class="p-6 mb-8 border border-red-200 rounded-lg bg-red-50 dark:bg-red-900/20 dark:border-red-800">
                    <h4 class="flex items-center mb-3 font-medium text-red-900 dark:text-red-300">
                        <i class="mr-2 fas fa-exclamation-circle"></i>
                        Alasan Penolakan
                    </h4>
                    <p class="text-sm text-red-800 dark:text-red-400">{{ $rejectionReason }}</p>
                </div>
                @endif

                <!-- Info Cards -->
                <div class="grid grid-cols-1 gap-4 mb-8 md:grid-cols-3">
                    <div class="p-4 text-center rounded-lg bg-gray-50 dark:bg-gray-700/50">
                        <i class="mb-2 text-2xl fas fa-user-edit text-primary-600 dark:text-primary-400"></i>
                        <h4 class="mb-1 font-medium text-gray-900 dark:text-white">Perbaiki Data</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Sesuaikan dengan catatan</p>
                    </div>
                    <div class="p-4 text-center rounded-lg bg-gray-50 dark:bg-gray-700/50">
                        <i class="mb-2 text-2xl fas fa-file-check text-success-600 dark:text-success-400"></i>
                        <h4 class="mb-1 font-medium text-gray-900 dark:text-white">Verifikasi Ulang</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Proses oleh admin PGRI</p>
                    </div>
                    <div class="p-4 text-center rounded-lg bg-gray-50 dark:bg-gray-700/50">
                        <i class="mb-2 text-2xl text-purple-600 fas fa-badge-check dark:text-purple-400"></i>
                        <h4 class="mb-1 font-medium text-gray-900 dark:text-white">Disetujui</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Akses penuh sistem</p>
                    </div>
                </div>

                <!-- Important Notes -->
                <div class="p-4 mb-8 border border-blue-200 rounded-lg bg-blue-50 dark:bg-blue-900/20 dark:border-blue-800">
                    <div class="flex items-start">
                        <i class="mt-1 mr-3 text-blue-600 fas fa-info-circle dark:text-blue-400"></i>
                        <div class="text-sm text-blue-900 dark:text-blue-300">
                            <p class="mb-2 font-medium">Hal yang Perlu Diperhatikan</p>
                            <ul class="mb-3 space-y-1 text-xs list-disc list-inside">
                                <li>Pastikan semua data yang Anda isi sesuai dengan dokumen resmi</li>
                                <li>Periksa kembali kelengkapan dokumen yang diunggah</li>
                                <li>Pastikan foto dan scan dokumen dapat dibaca dengan jelas</li>
                                <li>Hubungi admin jika Anda memerlukan bantuan lebih lanjut</li>
                            </ul>
                            <p class="mt-3 text-xs font-medium">Pilihan Aksi:</p>
                            <ul class="space-y-1 text-xs list-disc list-inside">
                                <li><strong>Lengkapi Data Kembali:</strong> Submit ulang semua data profil lengkap (data pribadi + data pekerjaan + dokumen)</li>
                                <li><strong>Ke Dashboard:</strong> Update data pribadi atau data pekerjaan saja tanpa submit ulang profil lengkap</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col justify-center gap-4 sm:flex-row">
                    <button wire:click="retryComplete" class="px-8 py-3 font-medium text-white transition-all duration-200 transform rounded-lg shadow-lg bg-linear-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 hover:shadow-xl hover:-translate-y-1">
                        <i class="mr-2 fas fa-edit"></i>Lengkapi Data Kembali
                    </button>
                    <button wire:click="goToDashboard" class="px-8 py-3 font-medium transition-all duration-200 transform border-2 rounded-lg shadow-lg text-primary-700 dark:text-primary-400 border-primary-600 dark:border-primary-500 hover:bg-primary-50 dark:hover:bg-primary-900/20 hover:shadow-xl hover:-translate-y-1">
                        <i class="mr-2 fas fa-tachometer-alt"></i>Ke Dashboard
                    </button>
                </div>
            </div>
        </div>

        <!-- Help Section -->
        <div class="mt-8 text-center">
            <p class="mb-2 text-gray-600 dark:text-gray-400">Butuh bantuan?</p>
            <div class="flex justify-center space-x-4">
                <a href="#" class="font-medium text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300">
                    <i class="mr-1 fas fa-phone"></i> Hubungi Kami
                </a>
                <a href="#" class="font-medium text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300">
                    <i class="mr-1 fas fa-book"></i> Panduan
                </a>
            </div>
        </div>
    </div>
</div>
