<div class="flex items-center justify-center min-h-screen p-4 bg-linear-to-br from-blue-50 via-white to-indigo-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="w-full max-w-4xl">
        <!-- Verification Status Card -->
        <div class="overflow-hidden bg-white shadow-xl dark:bg-gray-800 rounded-2xl animate-fade-in">
            <div class="p-6 text-white bg-linear-to-r from-blue-500 to-indigo-600">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="mb-2 text-2xl font-bold">Verifikasi Sedang Diproses</h2>
                        <p class="opacity-90">Data Anda sedang dalam proses verifikasi</p>
                    </div>
                    <div class="animate-spin-slow">
                        <i class="text-4xl fas fa-sync-alt opacity-80"></i>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <!-- Status Icon -->
                <div class="flex items-center justify-center mb-8">
                    <div class="relative">
                        <div class="p-8 bg-blue-100 rounded-full dark:bg-blue-900/30 animate-pulse-slow">
                            <i class="text-5xl text-blue-600 fas fa-hourglass-half dark:text-blue-400"></i>
                        </div>
                        <div class="absolute p-2 rounded-full -bottom-2 -right-2 bg-amber-500 animate-bounce-slow">
                            <i class="text-sm text-white fas fa-clock"></i>
                        </div>
                    </div>
                </div>

                <div class="mb-8 text-center">
                    <h3 class="mb-2 text-xl font-semibold text-gray-900 dark:text-white">Terima Kasih Telah Mengajukan Keanggotaan</h3>
                    <p class="max-w-2xl mx-auto text-gray-600 dark:text-gray-400">
                        Data keanggotaan Anda telah diterima dan sedang dalam proses verifikasi oleh tim PGRI.
                        Proses ini biasanya memakan waktu 3-5 hari kerja. Anda akan menerima notifikasi melalui email
                        setelah proses verifikasi selesai.
                    </p>
                </div>

                <!-- Submission Details -->
                <!--[if BLOCK]><![endif]--><?php if($submission): ?>
                <div class="p-6 mb-8 rounded-lg bg-gray-50 dark:bg-gray-700/50">
                    <h4 class="flex items-center mb-4 font-medium text-gray-900 dark:text-white">
                        <i class="mr-2 text-blue-600 fas fa-info-circle dark:text-blue-400"></i>
                        Detail Pengajuan
                    </h4>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Nomor Pengajuan</p>
                            <p class="font-medium text-gray-900 dark:text-white"><?php echo e($submissionNumber); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Tanggal Pengajuan</p>
                            <p class="font-medium text-gray-900 dark:text-white"><?php echo e($submittedDate); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Status Saat Ini</p>
                            <p class="font-medium text-blue-600 dark:text-blue-400">Sedang Diverifikasi</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Estimasi Selesai</p>
                            <p class="font-medium text-gray-900 dark:text-white"><?php echo e($estimatedDate); ?></p>
                        </div>
                    </div>
                </div>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                <!-- Verification Steps -->
                <div class="mb-8">
                    <h4 class="mb-6 text-lg font-semibold text-center text-gray-900 dark:text-white">Tahapan Verifikasi</h4>
                    <div class="relative flex items-start justify-between px-4">
                        <!-- Step 1: Data Diterima -->
                        <div class="relative z-10 flex flex-col items-center flex-1">
                            <div class="relative">
                                <div class="flex items-center justify-center w-14 h-14 text-white transition-all duration-300 rounded-full shadow-lg bg-linear-to-br from-green-500 to-green-600">
                                    <i class="text-xl fas fa-check"></i>
                                </div>
                                <div class="absolute -inset-1 bg-green-400 rounded-full opacity-20 animate-ping"></div>
                            </div>
                            <div class="mt-3 text-center">
                                <span class="block text-sm font-medium text-gray-900 dark:text-white">Data Diterima</span>
                                <span class="block mt-1 text-xs text-gray-500 dark:text-gray-400">Pengajuan berhasil</span>
                            </div>
                        </div>

                        <!-- Connector Line 1 -->
                        <div class="relative flex items-center flex-1 -mx-4" style="margin-top: 28px;">
                            <div class="w-full h-1 overflow-hidden bg-gray-200 rounded-full dark:bg-gray-700">
                                <div class="h-full transition-all duration-1000 rounded-full bg-linear-to-r from-green-500 to-blue-500 animate-pulse" style="width: 100%;"></div>
                            </div>
                        </div>

                        <!-- Step 2: Verifikasi -->
                        <div class="relative z-10 flex flex-col items-center flex-1">
                            <div class="relative">
                                <div class="flex items-center justify-center w-14 h-14 text-white transition-all duration-300 rounded-full shadow-lg bg-linear-to-br from-blue-500 to-blue-600 animate-pulse">
                                    <i class="text-xl fas fa-sync-alt fa-spin"></i>
                                </div>
                                <div class="absolute -inset-1 bg-blue-400 rounded-full opacity-30 animate-ping"></div>
                            </div>
                            <div class="mt-3 text-center">
                                <span class="block text-sm font-medium text-blue-600 dark:text-blue-400">Sedang Diverifikasi</span>
                                <span class="block mt-1 text-xs text-gray-500 dark:text-gray-400">Dalam proses</span>
                            </div>
                        </div>

                        <!-- Connector Line 2 -->
                        <div class="relative flex items-center flex-1 -mx-4" style="margin-top: 28px;">
                            <div class="w-full h-1 overflow-hidden bg-gray-200 rounded-full dark:bg-gray-700">
                                <div class="h-full transition-all duration-500 bg-gray-300 rounded-full dark:bg-gray-600" style="width: 0%;"></div>
                            </div>
                        </div>

                        <!-- Step 3: Disetujui -->
                        <div class="relative z-10 flex flex-col items-center flex-1">
                            <div class="relative">
                                <div class="flex items-center justify-center transition-all duration-300 rounded-full shadow w-14 h-14 bg-linear-to-br from-gray-300 to-gray-400 dark:from-gray-600 dark:to-gray-700">
                                    <i class="text-xl text-gray-500 fas fa-check dark:text-gray-400"></i>
                                </div>
                            </div>
                            <div class="mt-3 text-center">
                                <span class="block text-sm font-medium text-gray-500 dark:text-gray-400">Disetujui</span>
                                <span class="block mt-1 text-xs text-gray-400 dark:text-gray-500">Menunggu</span>
                            </div>
                        </div>
                    </div>

                    <!-- Progress Info -->
                    <div class="p-4 mt-6 text-center border border-blue-200 rounded-lg bg-blue-50 dark:bg-blue-900/20 dark:border-blue-800">
                        <div class="flex items-center justify-center text-sm text-blue-700 dark:text-blue-300">
                            <i class="mr-2 fas fa-info-circle"></i>
                            <span>Tim verifikasi sedang memeriksa kelengkapan data Anda</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col justify-center space-y-3 sm:flex-row sm:space-y-0 sm:space-x-4">
                    <a href="/" class="px-6 py-2 text-center text-gray-700 transition-colors bg-white border border-gray-300 rounded-lg dark:border-gray-600 dark:text-gray-300 dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <i class="mr-2 fas fa-home"></i>Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
<?php /**PATH E:\LocalWeb\ktapgri\resources\views/livewire/profile-status-pending.blade.php ENDPATH**/ ?>