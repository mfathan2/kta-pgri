<div class="flex-1">
    <div class="px-4 py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <!-- Welcome Section with KTA Info -->
        <div class="relative p-6 mb-8 overflow-hidden text-white shadow-xl bg-linear-to-r from-primary-500 to-primary-600 rounded-2xl">
            <div class="absolute top-0 right-0 w-64 h-64 -mt-32 -mr-32 bg-white rounded-full opacity-10"></div>
            <div class="relative z-10">
                <div class="flex flex-col items-center justify-between md:flex-row">
                    <div class="flex items-center space-x-4">
                        <!-- Foto Profil atau Inisial -->
                        <?php
                            $fotoDoc = $member ? $member->documents->where('document_type', 'foto')->first() : null;
                            $initials = $member && $member->nama_lengkap
                                ? strtoupper(collect(explode(' ', $member->nama_lengkap))->take(2)->map(fn($word) => substr($word, 0, 1))->join(''))
                                : 'U';
                        ?>
                        <div class="shrink-0">
                            <!--[if BLOCK]><![endif]--><?php if($fotoDoc): ?>
                                <img src="<?php echo e(Storage::url($fotoDoc->file_path)); ?>" alt="Foto Profil" class="object-cover w-16 h-16 border-4 border-white rounded-full shadow-lg">
                            <?php else: ?>
                                <div class="flex items-center justify-center w-16 h-16 text-2xl font-bold border-4 border-white rounded-full shadow-lg bg-white/20 backdrop-blur-sm">
                                    <?php echo e($initials); ?>

                                </div>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                        <div>
                            <h2 class="mb-2 text-2xl font-bold">Selamat Datang, <?php echo e($user->name); ?>!</h2>
                            <p class="mb-2 opacity-90">NPA: <?php echo e($member->npa ?? '-'); ?></p>
                            <!--[if BLOCK]><![endif]--><?php if($ktaCard): ?>
                            <div class="flex items-center space-x-4 text-sm">
                                <span class="flex items-center">
                                    <i class="mr-2 fas fa-id-card"></i>
                                    <?php echo e($ktaCard->card_number); ?>

                                </span>
                                <span class="flex items-center">
                                    <i class="mr-2 fas fa-calendar"></i>
                                    Berlaku: <?php echo e($ktaCard->expiry_date?->format('d M Y')); ?>

                                </span>
                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-white/20 backdrop-blur-sm">
                                    <i class="mr-1 fas fa-check-circle"></i>
                                    <?php echo e($ktaCard->status); ?>

                                </span>
                            </div>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    </div>
                    <div class="flex mt-4 space-x-3 md:mt-0">
                        <!--[if BLOCK]><![endif]--><?php if($ktaCard): ?>
                        <a href="<?php echo e(route('kta.download')); ?>" class="px-4 py-2 font-medium transition-all transform bg-white rounded-lg shadow-lg text-primary-600 hover:bg-gray-100 hover:scale-105">
                            <i class="mr-2 fas fa-download"></i>Unduh KTA Digital
                        </a>
                        <button wire:click="$toggle('showQRCode')" class="px-4 py-2 font-medium text-white transition-all rounded-lg bg-white/20 backdrop-blur-sm hover:bg-white/30">
                            <i class="mr-2 fas fa-qrcode"></i>QR Code
                        </button>
                        <?php else: ?>
                        <div class="px-4 py-2 rounded-lg bg-white/20 backdrop-blur-sm">
                            <i class="mr-2 fas fa-info-circle"></i>KTA belum tersedia
                        </div>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Management Cards -->
        <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-3">
            <!-- Data Pribadi Card -->
            <div class="overflow-hidden transition-all bg-white shadow-lg dark:bg-gray-800 rounded-2xl hover:shadow-xl">
                <div class="p-6 text-white bg-linear-to-br from-blue-500 to-blue-600">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm">
                            <i class="text-2xl fas fa-user"></i>
                        </div>
                        <!--[if BLOCK]><![endif]--><?php if($personalDataSubmission): ?>
                            <!--[if BLOCK]><![endif]--><?php if($personalDataSubmission->status === 'pending'): ?>
                                <span class="px-3 py-1 text-xs text-white rounded-full bg-amber-500 animate-pulse">
                                    <i class="mr-1 fas fa-clock"></i>
                                    Menunggu Verifikasi
                                </span>
                            <?php elseif($personalDataSubmission->status === 'rejected'): ?>
                                <button wire:click="showRejectionReason('<?php echo e(addslashes($personalDataSubmission->notes ?? 'Tidak ada alasan')); ?>')"
                                        class="px-3 py-1 text-xs text-white transition-all duration-200 bg-red-500 rounded-full hover:bg-red-600 hover:shadow-lg">
                                    <i class="mr-1 fas fa-exclamation-circle"></i>
                                    Perlu Perbaikan
                                    <i class="ml-1 fas fa-eye"></i>
                                </button>
                            <?php elseif($personalDataSubmission->status === 'approved'): ?>
                                <span class="px-3 py-1 text-xs text-white bg-green-500 rounded-full">
                                    <i class="mr-1 fas fa-check"></i>
                                    Telah Diperbarui
                                </span>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        <?php else: ?>
                            <span class="px-3 py-1 text-xs text-white bg-green-500 rounded-full">
                                <i class="mr-1 fas fa-check"></i>
                                Terverifikasi
                            </span>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                    <h3 class="mb-2 text-xl font-bold">Data Pribadi</h3>
                    <p class="text-sm opacity-90">NIK, alamat, kontak</p>
                </div>
                <div class="p-6">
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">NIK:</span>
                            <span class="font-medium text-gray-900 dark:text-white"><?php echo e($member->nik ?? '-'); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">No. HP:</span>
                            <span class="font-medium text-gray-900 dark:text-white"><?php echo e($member->no_hp ?? '-'); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Email:</span>
                            <span class="font-medium text-gray-900 dark:text-white"><?php echo e($member->email ?? '-'); ?></span>
                        </div>
                    </div>
                    <button wire:click="$set('activeModal', 'personal')" class="w-full px-4 py-2 mt-6 text-white transition-all bg-blue-500 rounded-lg hover:bg-blue-600">
                        <i class="mr-2 fas fa-edit"></i>Ubah Data Pribadi
                    </button>
                </div>
            </div>

            <!-- Data Pekerjaan Card -->
            <div class="overflow-hidden transition-all bg-white shadow-lg dark:bg-gray-800 rounded-2xl hover:shadow-xl">
                <div class="p-6 text-white bg-linear-to-br from-green-500 to-green-600">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm">
                            <i class="text-2xl fas fa-briefcase"></i>
                        </div>
                        <!--[if BLOCK]><![endif]--><?php if($workDataSubmission): ?>
                            <!--[if BLOCK]><![endif]--><?php if($workDataSubmission->status === 'pending'): ?>
                                <span class="px-3 py-1 text-xs text-white rounded-full bg-amber-500 animate-pulse">
                                    <i class="mr-1 fas fa-clock"></i>
                                    Menunggu Verifikasi
                                </span>
                            <?php elseif($workDataSubmission->status === 'rejected'): ?>
                                <button wire:click="showRejectionReason('<?php echo e(addslashes($workDataSubmission->notes ?? 'Tidak ada alasan')); ?>')"
                                        class="px-3 py-1 text-xs text-white transition-all duration-200 bg-red-500 rounded-full hover:bg-red-600 hover:shadow-lg">
                                    <i class="mr-1 fas fa-exclamation-circle"></i>
                                    Perlu Perbaikan
                                    <i class="ml-1 fas fa-eye"></i>
                                </button>
                            <?php elseif($workDataSubmission->status === 'approved'): ?>
                                <span class="px-3 py-1 text-xs text-white bg-green-500 rounded-full">
                                    <i class="mr-1 fas fa-check"></i>
                                    Telah Diperbarui
                                </span>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        <?php else: ?>
                            <span class="px-3 py-1 text-xs text-white bg-green-500 rounded-full">
                                <i class="mr-1 fas fa-check"></i>
                                Terverifikasi
                            </span>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                    <h3 class="mb-2 text-xl font-bold">Data Pekerjaan</h3>
                    <p class="text-sm opacity-90">Instansi, jabatan, pendidikan</p>
                </div>
                <div class="p-6">
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Instansi:</span>
                            <span class="font-medium text-gray-900 dark:text-white"><?php echo e($workData->nama_instansi ?? '-'); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Status:</span>
                            <span class="font-medium text-gray-900 dark:text-white"><?php echo e($workData->status_pegawai ?? '-'); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Jenjang:</span>
                            <span class="font-medium text-gray-900 dark:text-white"><?php echo e($workData->jenjang_mengajar ?? '-'); ?></span>
                        </div>
                    </div>
                    <button wire:click="$set('activeModal', 'work')" class="w-full px-4 py-2 mt-6 text-white transition-all bg-green-500 rounded-lg hover:bg-green-600">
                        <i class="mr-2 fas fa-edit"></i>Ubah Data Pekerjaan
                    </button>
                </div>
            </div>

            <!-- Dokumen Card -->
            <div class="overflow-hidden transition-all bg-white shadow-lg dark:bg-gray-800 rounded-2xl hover:shadow-xl">
                <div class="p-6 text-white bg-linear-to-br from-purple-500 to-purple-600">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm">
                            <i class="text-2xl fas fa-file-alt"></i>
                        </div>
                        <!--[if BLOCK]><![endif]--><?php if($documentsSubmission): ?>
                            <!--[if BLOCK]><![endif]--><?php if($documentsSubmission->status === 'pending'): ?>
                                <span class="px-3 py-1 text-xs text-white rounded-full bg-amber-500 animate-pulse">
                                    <i class="mr-1 fas fa-clock"></i>
                                    Menunggu Verifikasi
                                </span>
                            <?php elseif($documentsSubmission->status === 'rejected'): ?>
                                <button wire:click="showRejectionReason('<?php echo e(addslashes($documentsSubmission->notes ?? 'Tidak ada alasan')); ?>')"
                                        class="px-3 py-1 text-xs text-white transition-all duration-200 bg-red-500 rounded-full hover:bg-red-600 hover:shadow-lg">
                                    <i class="mr-1 fas fa-exclamation-circle"></i>
                                    Perlu Perbaikan
                                    <i class="ml-1 fas fa-eye"></i>
                                </button>
                            <?php elseif($documentsSubmission->status === 'approved'): ?>
                                <span class="px-3 py-1 text-xs text-white bg-green-500 rounded-full">
                                    <i class="mr-1 fas fa-check"></i>
                                    Telah Diperbarui
                                </span>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        <?php else: ?>
                            <span class="px-3 py-1 text-xs text-white bg-green-500 rounded-full">
                                <i class="mr-1 fas fa-check"></i>
                                Terverifikasi
                            </span>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                    <h3 class="mb-2 text-xl font-bold">Dokumen</h3>
                    <p class="text-sm opacity-90">Foto, KTP, ijazah</p>
                </div>
                <div class="p-6">
                    <div class="space-y-3 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Foto:</span>
                            <!--[if BLOCK]><![endif]--><?php if($member && $member->documents->where('document_type', 'foto')->first()): ?>
                            <span class="text-green-600 dark:text-green-400"><i class="fas fa-check-circle"></i> Ada</span>
                            <?php else: ?>
                            <span class="text-amber-600 dark:text-amber-400"><i class="fas fa-times-circle"></i> Belum</span>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 dark:text-gray-400">KTP:</span>
                            <!--[if BLOCK]><![endif]--><?php if($member && $member->documents->where('document_type', 'ktp')->first()): ?>
                            <span class="text-green-600 dark:text-green-400"><i class="fas fa-check-circle"></i> Ada</span>
                            <?php else: ?>
                            <span class="text-amber-600 dark:text-amber-400"><i class="fas fa-times-circle"></i> Belum</span>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Ijazah:</span>
                            <!--[if BLOCK]><![endif]--><?php if($member && $member->documents->where('document_type', 'ijazah')->first()): ?>
                            <span class="text-green-600 dark:text-green-400"><i class="fas fa-check-circle"></i> Ada</span>
                            <?php else: ?>
                            <span class="text-amber-600 dark:text-amber-400"><i class="fas fa-times-circle"></i> Belum</span>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    </div>
                    <button wire:click="$set('activeModal', 'document')" class="w-full px-4 py-2 mt-6 text-white transition-all bg-purple-500 rounded-lg hover:bg-purple-600">
                        <i class="mr-2 fas fa-upload"></i>Kelola Dokumen
                    </button>
                </div>
            </div>
        </div>

        <!-- KTA Card Status (from kta_cards table) -->
        <!--[if BLOCK]><![endif]--><?php if($ktaCard): ?>
        <div class="p-6 mb-8 bg-white shadow-lg dark:bg-gray-800 rounded-2xl">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <div class="flex items-center justify-center w-12 h-12 mr-3 rounded-lg bg-amber-100 dark:bg-amber-900/30">
                        <i class="text-2xl fas fa-id-card text-amber-600 dark:text-amber-400"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Status Kartu KTA</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Informasi kartu keanggotaan Anda</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                    <p class="mb-1 text-sm text-gray-500 dark:text-gray-400">Nomor KTA</p>
                    <p class="text-lg font-bold text-gray-900 dark:text-white"><?php echo e($ktaCard->card_number); ?></p>
                </div>
                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                    <p class="mb-1 text-sm text-gray-500 dark:text-gray-400">Tanggal Terbit</p>
                    <p class="text-lg font-bold text-gray-900 dark:text-white"><?php echo e($ktaCard->issue_date?->format('d M Y')); ?></p>
                </div>
                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                    <p class="mb-1 text-sm text-gray-500 dark:text-gray-400">Tanggal Kadaluarsa</p>
                    <p class="text-lg font-bold text-gray-900 dark:text-white"><?php echo e($ktaCard->expiry_date?->format('d M Y')); ?></p>
                </div>
                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                    <p class="mb-1 text-sm text-gray-500 dark:text-gray-400">Status Kartu</p>
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-<?php echo e($ktaCard->status === 'active' ? 'green' : 'gray'); ?>-100 text-<?php echo e($ktaCard->status === 'active' ? 'green' : 'gray'); ?>-700">
                        <?php echo e(ucfirst($ktaCard->status)); ?>

                    </span>
                </div>
            </div>
        </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

        <!-- Info Notice -->
        <div class="p-4 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-800 rounded-xl">
            <div class="flex items-start">
                <i class="mt-1 mr-3 text-blue-600 fas fa-info-circle dark:text-blue-400"></i>
                <div>
                    <p class="text-sm font-medium text-blue-900 dark:text-blue-300">Perubahan Data Memerlukan Verifikasi</p>
                    <p class="mt-1 text-xs text-blue-700 dark:text-blue-400">Setiap perubahan data yang Anda lakukan akan diverifikasi oleh admin dalam 1-3 hari kerja. Status perubahan dapat dilihat di halaman profil.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 1: Data Pribadi -->
    <!--[if BLOCK]><![endif]--><?php if($activeModal === 'personal'): ?>
        <?php if (isset($component)) { $__componentOriginal23bf3bcb794566ecdeda5b9d990c4dbd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23bf3bcb794566ecdeda5b9d990c4dbd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modals.personal-data','data' => ['member' => $member,'personalData' => $personalData,'provinces' => $provinces,'kabupatens' => $kabupatens,'kecamatans' => $kecamatans,'desas' => $desas]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modals.personal-data'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['member' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($member),'personalData' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($personalData),'provinces' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($provinces),'kabupatens' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kabupatens),'kecamatans' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kecamatans),'desas' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($desas)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23bf3bcb794566ecdeda5b9d990c4dbd)): ?>
<?php $attributes = $__attributesOriginal23bf3bcb794566ecdeda5b9d990c4dbd; ?>
<?php unset($__attributesOriginal23bf3bcb794566ecdeda5b9d990c4dbd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23bf3bcb794566ecdeda5b9d990c4dbd)): ?>
<?php $component = $__componentOriginal23bf3bcb794566ecdeda5b9d990c4dbd; ?>
<?php unset($__componentOriginal23bf3bcb794566ecdeda5b9d990c4dbd); ?>
<?php endif; ?>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

    <!-- Modal 2: Data Pekerjaan -->
    <!--[if BLOCK]><![endif]--><?php if($activeModal === 'work'): ?>
        <?php if (isset($component)) { $__componentOriginal7ee52cbec532e927643e6bd58e83733c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ee52cbec532e927643e6bd58e83733c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modals.work-data','data' => ['workData' => $workData,'workDataForm' => $workDataForm,'provinces' => $provinces,'kabupatensTugas' => $kabupatensTugas,'kecamatansTugas' => $kecamatansTugas,'desasTugas' => $desasTugas]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modals.work-data'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['workData' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($workData),'workDataForm' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($workDataForm),'provinces' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($provinces),'kabupatensTugas' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kabupatensTugas),'kecamatansTugas' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kecamatansTugas),'desasTugas' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($desasTugas)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7ee52cbec532e927643e6bd58e83733c)): ?>
<?php $attributes = $__attributesOriginal7ee52cbec532e927643e6bd58e83733c; ?>
<?php unset($__attributesOriginal7ee52cbec532e927643e6bd58e83733c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7ee52cbec532e927643e6bd58e83733c)): ?>
<?php $component = $__componentOriginal7ee52cbec532e927643e6bd58e83733c; ?>
<?php unset($__componentOriginal7ee52cbec532e927643e6bd58e83733c); ?>
<?php endif; ?>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

    <!-- Modal 3: Dokumen -->
    <!--[if BLOCK]><![endif]--><?php if($activeModal === 'document'): ?>
        <?php if (isset($component)) { $__componentOriginal15763886ee1eee695f25aac1c7d139d0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal15763886ee1eee695f25aac1c7d139d0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modals.document-upload','data' => ['member' => $member]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modals.document-upload'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['member' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($member)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal15763886ee1eee695f25aac1c7d139d0)): ?>
<?php $attributes = $__attributesOriginal15763886ee1eee695f25aac1c7d139d0; ?>
<?php unset($__attributesOriginal15763886ee1eee695f25aac1c7d139d0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal15763886ee1eee695f25aac1c7d139d0)): ?>
<?php $component = $__componentOriginal15763886ee1eee695f25aac1c7d139d0; ?>
<?php unset($__componentOriginal15763886ee1eee695f25aac1c7d139d0); ?>
<?php endif; ?>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

    <!-- Success Notification -->
    <!--[if BLOCK]><![endif]--><?php if($showSuccessNotification): ?>
    <div class="fixed z-50 top-4 right-4 animate-slide-down">
        <div class="flex items-center px-6 py-4 text-white bg-green-500 rounded-lg shadow-lg">
            <i class="mr-3 text-xl fas fa-check-circle"></i>
            <div>
                <p class="font-semibold"><?php echo e($successMessage); ?></p>
                <p class="text-sm opacity-90">Data akan diverifikasi oleh admin</p>
            </div>
        </div>
    </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

    <!-- QR Code Modal -->
    <!--[if BLOCK]><![endif]--><?php if($showQRCode && $ktaCard): ?>
    <div class="fixed inset-0 z-50 w-full h-full overflow-y-auto bg-gray-600 bg-opacity-50" wire:click.self="$toggle('showQRCode')">
        <div class="relative p-5 mx-auto bg-white border shadow-2xl top-20 w-96 rounded-2xl dark:bg-gray-800">
            <div class="p-6 text-center">
                <h3 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">QR Code KTA</h3>
                <div class="inline-block p-4 mb-4 bg-white rounded-lg">
                    <!--[if BLOCK]><![endif]--><?php if($ktaCard->qr_code): ?>
                    <img src="<?php echo e(Storage::url($ktaCard->qr_code)); ?>" alt="QR Code" class="w-64 h-64">
                    <?php else: ?>
                    <div class="flex items-center justify-center w-64 h-64 bg-gray-100 rounded-lg dark:bg-gray-700">
                        <i class="text-6xl text-gray-400 fas fa-qrcode"></i>
                    </div>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </div>
                <p class="mb-2 text-sm text-gray-600 dark:text-gray-400"><?php echo e($user->name); ?></p>
                <p class="mb-4 text-xs text-gray-500 dark:text-gray-400"><?php echo e($ktaCard->card_number); ?></p>
                <button wire:click="$toggle('showQRCode')" class="px-6 py-2 text-white rounded-lg bg-primary-600 hover:bg-primary-700">
                    Tutup
                </button>
            </div>
        </div>
    </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

    
    <!--[if BLOCK]><![endif]--><?php if($showRejectionModal): ?>
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
         x-data
         x-init="$el.focus()"
         @keydown.escape.window="$wire.closeRejectionModal()">
        <div class="relative w-full max-w-md overflow-hidden transition-all transform bg-white shadow-2xl dark:bg-gray-800 rounded-2xl"
             @click.away="$wire.closeRejectionModal()">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="flex items-center justify-center w-10 h-10 bg-red-100 rounded-full dark:bg-red-900/30">
                            <i class="text-lg text-red-600 fas fa-exclamation-circle dark:text-red-400"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Alasan Penolakan</h3>
                    </div>
                    <button wire:click="closeRejectionModal"
                            class="text-gray-400 transition-colors hover:text-gray-600 dark:hover:text-gray-300">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="p-4 mb-4 border-l-4 border-red-500 rounded-lg bg-red-50 dark:bg-red-900/20">
                    <p class="text-sm text-gray-700 whitespace-pre-wrap dark:text-gray-300"><?php echo e($rejectionReason); ?></p>
                </div>

                <div class="flex justify-end">
                    <button wire:click="closeRejectionModal"
                            class="px-6 py-2 text-white transition-all duration-200 rounded-lg bg-primary-600 hover:bg-primary-700 hover:shadow-lg">
                        <i class="mr-2 fas fa-check"></i>
                        Mengerti
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
</div>
<?php /**PATH E:\LocalWeb\ktapgri\resources\views/livewire/dashboard-new.blade.php ENDPATH**/ ?>