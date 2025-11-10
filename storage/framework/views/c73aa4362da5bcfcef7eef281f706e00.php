<div class="min-h-screen py-12 bg-gradient-to-br from-primary-50 via-white to-secondary-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="max-w-4xl px-4 mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 mb-4 rounded-full bg-primary-100 dark:bg-primary-900/30">
                <i class="text-3xl fas fa-user-edit text-primary-600 dark:text-primary-400"></i>
            </div>
            <h1 class="mb-2 text-3xl font-bold text-gray-900 dark:text-white">Lengkapi Data Keanggotaan</h1>
            <p class="text-gray-600 dark:text-gray-400">Silakan lengkapi data diri Anda untuk melanjutkan proses keanggotaan PGRI</p>
        </div>

        <!-- Progress Steps -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center flex-1">
                    <div class="flex items-center justify-center w-10 h-10 <?php echo e($currentStep >= 1 ? 'bg-primary-600' : 'bg-gray-300'); ?> rounded-full text-white">
                        <!--[if BLOCK]><![endif]--><?php if($currentStep > 1): ?>
                            <i class="fas fa-check"></i>
                        <?php else: ?>
                            1
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                    <span class="ml-2 text-sm font-medium <?php echo e($currentStep >= 1 ? 'text-primary-600 dark:text-primary-400' : 'text-gray-500'); ?>">Data Pribadi</span>
                </div>
                <div class="flex-1 h-1 <?php echo e($currentStep >= 2 ? 'bg-primary-600' : 'bg-gray-300'); ?> mx-2"></div>
                <div class="flex items-center flex-1">
                    <div class="flex items-center justify-center w-10 h-10 <?php echo e($currentStep >= 2 ? 'bg-primary-600' : 'bg-gray-300'); ?> rounded-full text-white">
                        <!--[if BLOCK]><![endif]--><?php if($currentStep > 2): ?>
                            <i class="fas fa-check"></i>
                        <?php else: ?>
                            2
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                    <span class="ml-2 text-sm font-medium <?php echo e($currentStep >= 2 ? 'text-primary-600 dark:text-primary-400' : 'text-gray-500'); ?>">Data Pekerjaan</span>
                </div>
                <div class="flex-1 h-1 <?php echo e($currentStep >= 3 ? 'bg-primary-600' : 'bg-gray-300'); ?> mx-2"></div>
                <div class="flex items-center flex-1">
                    <div class="flex items-center justify-center w-10 h-10 <?php echo e($currentStep >= 3 ? 'bg-primary-600' : 'bg-gray-300'); ?> rounded-full text-white">
                        3
                    </div>
                    <span class="ml-2 text-sm font-medium <?php echo e($currentStep >= 3 ? 'text-primary-600 dark:text-primary-400' : 'text-gray-500'); ?>">Dokumen</span>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="overflow-hidden bg-white shadow-xl dark:bg-gray-800 rounded-2xl">
            <form wire:submit="submit">
                <!-- Step 1: Data Pribadi -->
                <!--[if BLOCK]><![endif]--><?php if($currentStep === 1): ?>
                <div class="p-8">
                    <h3 class="flex items-center mb-6 text-xl font-bold text-gray-900 dark:text-white">
                        <i class="mr-2 fas fa-user text-primary-600 dark:text-primary-400"></i>
                        Data Pribadi
                    </h3>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap *</label>
                            <input type="text" wire:model="nama_lengkap" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nama_lengkap'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Gelar Depan</label>
                            <input type="text" wire:model="gelar_depan" placeholder="Dr., Ir., dll" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['gelar_depan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Gelar Belakang</label>
                            <input type="text" wire:model="gelar_belakang" placeholder="S.Pd., M.Pd., dll" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['gelar_belakang'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">NIK *</label>
                            <input type="text" wire:model="nik" maxlength="16" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nik'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Nomor HP *</label>
                            <input type="text" wire:model="no_hp" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Tempat Lahir *</label>
                            <input type="text" wire:model="tmp_lhr" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['tmp_lhr'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Lahir *</label>
                            <input type="date" wire:model="tgl_lhr" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['tgl_lhr'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Jenis Kelamin *</label>
                            <select wire:model="jenis_kelamin" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $jenisKelaminOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($option->value); ?>"><?php echo e($option->value); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['jenis_kelamin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Agama *</label>
                            <select wire:model="agama" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $agamaOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($option->value); ?>"><?php echo e($option->value); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['agama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Golongan Darah</label>
                            <select wire:model="gol_darah" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Pilih Golongan Darah</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $golDarahOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($option->value); ?>"><?php echo e($option->value); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['gol_darah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div class="md:col-span-2">
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Alamat *</label>
                            <textarea wire:model="alamat" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white"></textarea>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Kode Pos</label>
                            <input type="text" wire:model="kode_pos" maxlength="10" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['kode_pos'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <!-- Wilayah Tempat Tinggal -->
                        <div class="md:col-span-2">
                            <h4 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Wilayah Tempat Tinggal</h4>
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Provinsi</label>
                            <select wire:model.live="residence_province_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Pilih Provinsi</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $provinces; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $province): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($province->id); ?>"><?php echo e($province->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['residence_province_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Kabupaten/Kota</label>
                            <select wire:model.live="residence_regency_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white" <?php echo e(!$residence_province_id ? 'disabled' : ''); ?>>
                                <option value="">Pilih Kabupaten/Kota</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $regencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $regency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($regency->id); ?>"><?php echo e($regency->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['residence_regency_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Kecamatan</label>
                            <select wire:model.live="residence_district_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white" <?php echo e(!$residence_regency_id ? 'disabled' : ''); ?>>
                                <option value="">Pilih Kecamatan</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($district->id); ?>"><?php echo e($district->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['residence_district_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Desa/Kelurahan</label>
                            <select wire:model="residence_village_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white" <?php echo e(!$residence_district_id ? 'disabled' : ''); ?>>
                                <option value="">Pilih Desa/Kelurahan</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $villages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $village): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($village->id); ?>"><?php echo e($village->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['residence_village_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    </div>
                </div>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                <!-- Step 2: Data Pekerjaan -->
                <!--[if BLOCK]><![endif]--><?php if($currentStep === 2): ?>
                <div class="p-8">
                    <h3 class="flex items-center mb-6 text-xl font-bold text-gray-900 dark:text-white">
                        <i class="mr-2 fas fa-briefcase text-primary-600 dark:text-primary-400"></i>
                        Data Pekerjaan
                    </h3>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Nama Sekolah/Instansi *</label>
                            <input type="text" wire:model="nama_instansi" placeholder="Contoh: SD Negeri 1 Jakarta" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nama_instansi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">NIP</label>
                            <input type="text" wire:model="nip" placeholder="18 digit" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nip'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">NUPTK</label>
                            <input type="text" wire:model="nuptk" placeholder="16 digit" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nuptk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Status Kepegawaian *</label>
                            <select wire:model="status_pegawai" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $statusPegawaiOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($option->value); ?>"><?php echo e($option->value); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['status_pegawai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Pangkat/Golongan</label>
                            <select wire:model="pangkat_gol" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Pilih Pangkat/Golongan</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $pangkatGolOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($option->value); ?>"><?php echo e($option->value); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['pangkat_gol'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Jabatan</label>
                            <input type="text" wire:model="jabatan" placeholder="Contoh: Guru Kelas, Kepala Sekolah" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['jabatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Unit Kerja/Bagian</label>
                            <input type="text" wire:model="unit_kerja" placeholder="Contoh: Kelas 3A, Bidang Kurikulum" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['unit_kerja'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Jenjang Mengajar *</label>
                            <select wire:model="jenjang_mengajar" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $jenjangMengajarOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($option->value); ?>"><?php echo e($option->value); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['jenjang_mengajar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Mata Pelajaran</label>
                            <input type="text" wire:model="mata_pelajaran" placeholder="Contoh: Matematika, Bahasa Indonesia" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['mata_pelajaran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Sertifikat Pendidik</label>
                            <select wire:model="sertifikat_pendidik" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $sertifikatPendidikOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($option->value); ?>"><?php echo e($option->value); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['sertifikat_pendidik'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Pendidikan Terakhir *</label>
                            <select wire:model="pendidikan" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $pendidikanOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($option->value); ?>"><?php echo e($option->value); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['pendidikan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">TMT CPNS</label>
                            <input type="date" wire:model="tmt_cpns" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['tmt_cpns'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <!-- Wilayah Tempat Kerja -->
                        <div class="md:col-span-2">
                            <h4 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Wilayah Tempat Kerja</h4>
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Provinsi</label>
                            <select wire:model.live="work_province_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Pilih Provinsi</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $provinces; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $province): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($province->id); ?>"><?php echo e($province->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['work_province_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Kabupaten/Kota</label>
                            <select wire:model.live="work_regency_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white" <?php echo e(!$work_province_id ? 'disabled' : ''); ?>>
                                <option value="">Pilih Kabupaten/Kota</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $work_regencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $regency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($regency->id); ?>"><?php echo e($regency->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['work_regency_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Kecamatan</label>
                            <select wire:model.live="work_district_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white" <?php echo e(!$work_regency_id ? 'disabled' : ''); ?>>
                                <option value="">Pilih Kecamatan</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $work_districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($district->id); ?>"><?php echo e($district->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['work_district_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Desa/Kelurahan</label>
                            <select wire:model="work_village_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white" <?php echo e(!$work_district_id ? 'disabled' : ''); ?>>
                                <option value="">Pilih Desa/Kelurahan</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $work_villages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $village): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($village->id); ?>"><?php echo e($village->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['work_village_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div class="md:col-span-2">
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Alamat Lengkap Tempat Kerja</label>
                            <textarea wire:model="work_alamat" rows="3" placeholder="Alamat lengkap tempat kerja" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white"></textarea>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['work_alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    </div>
                </div>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                <!-- Step 3: Dokumen -->
                <!--[if BLOCK]><![endif]--><?php if($currentStep === 3): ?>
                <div class="p-8">
                    <h3 class="flex items-center mb-6 text-xl font-bold text-gray-900 dark:text-white">
                        <i class="mr-2 fas fa-file-upload text-primary-600 dark:text-primary-400"></i>
                        Dokumen Pendukung
                    </h3>
                    <div class="space-y-6">
                        <div class="p-4 border border-blue-200 rounded-lg bg-blue-50 dark:bg-blue-900/20 dark:border-blue-800">
                            <div class="flex items-start">
                                <i class="mt-1 mr-3 text-blue-600 fas fa-info-circle dark:text-blue-400"></i>
                                <div class="text-sm text-blue-900 dark:text-blue-300">
                                    <p class="mb-1 font-medium">Informasi Upload Dokumen</p>
                                    <ul class="space-y-1 text-xs list-disc list-inside">
                                        <li>Foto pas: Format JPG/PNG, maksimal 2MB</li>
                                        <li>KTP: Format JPG/PNG/PDF, maksimal 5MB</li>
                                        <li>Ijazah: Format PDF, maksimal 5MB</li>
                                        <li>Dokumen bersifat opsional namun direkomendasikan untuk mempercepat proses verifikasi</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <!-- Foto -->
                            <div>
                                <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Foto Pas (3x4) <span class="text-red-500">*</span>
                                </label>
                                <div class="p-4 text-center border-2 border-gray-300 border-dashed rounded-lg dark:border-gray-600">
                                    <!--[if BLOCK]><![endif]--><?php if($foto): ?>
                                        <img src="<?php echo e($foto->temporaryUrl()); ?>" class="object-cover w-24 h-32 mx-auto mb-2 rounded-lg">
                                        <button type="button" wire:click="$set('foto', null)" class="text-xs text-red-600 hover:text-red-700">
                                            <i class="mr-1 fas fa-times"></i>Hapus
                                        </button>
                                    <?php else: ?>
                                        <i class="mb-2 text-3xl text-gray-400 fas fa-camera dark:text-gray-500"></i>
                                        <label class="block cursor-pointer">
                                            <span class="text-sm text-primary-600 dark:text-primary-400 hover:text-primary-700">Pilih Foto</span>
                                            <input type="file" wire:model="foto" accept="image/*" class="hidden">
                                        </label>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </div>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <!-- KTP -->
                            <div>
                                <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Scan KTP <span class="text-red-500">*</span>
                                </label>
                                <div class="p-4 text-center border-2 border-gray-300 border-dashed rounded-lg dark:border-gray-600">
                                    <!--[if BLOCK]><![endif]--><?php if($ktp_file): ?>
                                        <i class="mb-2 text-4xl text-green-600 fas fa-file-image dark:text-green-400"></i>
                                        <p class="mb-2 text-xs text-gray-600 dark:text-gray-400"><?php echo e($ktp_file->getClientOriginalName()); ?></p>
                                        <button type="button" wire:click="$set('ktp_file', null)" class="text-xs text-red-600 hover:text-red-700">
                                            <i class="mr-1 fas fa-times"></i>Hapus
                                        </button>
                                    <?php else: ?>
                                        <i class="mb-2 text-3xl text-gray-400 fas fa-id-card dark:text-gray-500"></i>
                                        <label class="block cursor-pointer">
                                            <span class="text-sm text-primary-600 dark:text-primary-400 hover:text-primary-700">Pilih File</span>
                                            <input type="file" wire:model="ktp_file" accept="image/*,.pdf" class="hidden">
                                        </label>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </div>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['ktp_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <!-- Ijazah -->
                            <div>
                                <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Scan Ijazah (Opsional)</label>
                                <div class="p-4 text-center border-2 border-gray-300 border-dashed rounded-lg dark:border-gray-600">
                                    <!--[if BLOCK]><![endif]--><?php if($ijazah_file): ?>
                                        <i class="mb-2 text-4xl text-red-600 fas fa-file-pdf dark:text-red-400"></i>
                                        <p class="mb-2 text-xs text-gray-600 dark:text-gray-400"><?php echo e($ijazah_file->getClientOriginalName()); ?></p>
                                        <button type="button" wire:click="$set('ijazah_file', null)" class="text-xs text-red-600 hover:text-red-700">
                                            <i class="mr-1 fas fa-times"></i>Hapus
                                        </button>
                                    <?php else: ?>
                                        <i class="mb-2 text-3xl text-gray-400 fas fa-graduation-cap dark:text-gray-500"></i>
                                        <label class="block cursor-pointer">
                                            <span class="text-sm text-primary-600 dark:text-primary-400 hover:text-primary-700">Pilih File</span>
                                            <input type="file" wire:model="ijazah_file" accept=".pdf,.jpg,.jpeg,.png" class="hidden">
                                        </label>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </div>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['ijazah_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <!-- Sertifikat Pendidik -->
                            <div>
                                <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Sertifikat Pendidik (Opsional)</label>
                                <div class="p-4 text-center border-2 border-gray-300 border-dashed rounded-lg dark:border-gray-600">
                                    <!--[if BLOCK]><![endif]--><?php if($sertifikat_pendidik_file): ?>
                                        <i class="mb-2 text-4xl text-red-600 fas fa-file-pdf dark:text-red-400"></i>
                                        <p class="mb-2 text-xs text-gray-600 dark:text-gray-400"><?php echo e($sertifikat_pendidik_file->getClientOriginalName()); ?></p>
                                        <button type="button" wire:click="$set('sertifikat_pendidik_file', null)" class="text-xs text-red-600 hover:text-red-700">
                                            <i class="mr-1 fas fa-times"></i>Hapus
                                        </button>
                                    <?php else: ?>
                                        <i class="mb-2 text-3xl text-gray-400 fas fa-certificate dark:text-gray-500"></i>
                                        <label class="block cursor-pointer">
                                            <span class="text-sm text-primary-600 dark:text-primary-400 hover:text-primary-700">Pilih File</span>
                                            <input type="file" wire:model="sertifikat_pendidik_file" accept=".pdf,.jpg,.jpeg,.png" class="hidden">
                                        </label>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </div>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['sertifikat_pendidik_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        </div>

                        <div wire:loading wire:target="foto, ktp_file, ijazah_file, sertifikat_pendidik_file" class="text-sm text-center text-gray-600 dark:text-gray-400">
                            <i class="mr-2 fas fa-spinner fa-spin"></i>Mengupload file...
                        </div>
                    </div>
                </div>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                <!-- Navigation Buttons -->
                <div class="flex justify-between px-8 py-6 border-t border-gray-200 bg-gray-50 dark:bg-gray-700/50 dark:border-gray-700">
                    <button type="button" wire:click="previousStep"
                        <?php if($currentStep === 1): ?> disabled <?php endif; ?>
                        class="px-6 py-2 text-gray-700 transition-colors bg-white border border-gray-300 rounded-lg dark:border-gray-600 dark:text-gray-300 dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="mr-2 fas fa-arrow-left"></i>Sebelumnya
                    </button>

                    <!--[if BLOCK]><![endif]--><?php if($currentStep < $totalSteps): ?>
                        <button type="button" wire:click="nextStep" class="px-6 py-2 text-white transition-all rounded-lg shadow bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 hover:shadow-lg">
                            Selanjutnya<i class="ml-2 fas fa-arrow-right"></i>
                        </button>
                    <?php else: ?>
                        <button type="submit" class="px-6 py-2 text-white transition-all rounded-lg shadow bg-gradient-to-r from-success-600 to-success-700 hover:from-success-700 hover:to-success-800 hover:shadow-lg">
                            <i class="mr-2 fas fa-paper-plane"></i>Kirim Data untuk Verifikasi
                        </button>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </div>
            </form>
        </div>

        <!-- Help Text -->
        <div class="mt-6 text-sm text-center text-gray-600 dark:text-gray-400">
            <p>Butuh bantuan? <a href="#" class="text-primary-600 dark:text-primary-400 hover:underline">Hubungi Kami</a></p>
        </div>
    </div>
</div>
<?php /**PATH E:\LocalWeb\ktapgri\resources\views/livewire/profile-complete.blade.php ENDPATH**/ ?>