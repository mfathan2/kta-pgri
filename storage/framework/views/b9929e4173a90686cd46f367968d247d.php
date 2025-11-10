<div class="px-4 py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">
    
    <!--[if BLOCK]><![endif]--><?php if($showSuccessNotification): ?>
    <div class="fixed z-50 transform -translate-x-1/2 top-4 left-1/2 animate-bounce-in">
        <div class="flex items-center p-4 space-x-3 bg-green-100 border border-green-200 shadow-lg dark:bg-green-900/30 dark:border-green-800 rounded-xl">
            <div class="flex items-center justify-center w-10 h-10 bg-green-200 rounded-full dark:bg-green-800">
                <i class="text-green-600 fas fa-check dark:text-green-300"></i>
            </div>
            <p class="font-medium text-green-800 dark:text-green-200"><?php echo e($successMessage); ?></p>
            <button wire:click="$set('showSuccessNotification', false)" class="ml-4 text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-200">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

    
    <!--[if BLOCK]><![endif]--><?php if($showErrorNotification): ?>
    <div class="fixed z-50 transform -translate-x-1/2 top-4 left-1/2 animate-bounce-in">
        <div class="flex items-center p-4 space-x-3 bg-red-100 border border-red-200 shadow-lg dark:bg-red-900/30 dark:border-red-800 rounded-xl">
            <div class="flex items-center justify-center w-10 h-10 bg-red-200 rounded-full dark:bg-red-800">
                <i class="text-red-600 fas fa-exclamation-circle dark:text-red-300"></i>
            </div>
            <p class="font-medium text-red-800 dark:text-red-200"><?php echo e($errorMessage); ?></p>
            <button wire:click="$set('showErrorNotification', false)" class="ml-4 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-200">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
            <i class="mr-2 fas fa-cog"></i>
            Pengaturan Akun
        </h1>
        <p class="mt-2 text-gray-600 dark:text-gray-400">Kelola foto profil dan keamanan akun Anda</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        
        <div class="overflow-hidden transition-shadow duration-300 bg-white shadow-lg dark:bg-gray-800 rounded-2xl hover:shadow-xl">
            <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-primary-600 to-primary-700 dark:border-gray-700">
                <h2 class="flex items-center text-xl font-semibold text-primary-700 dark:text-primary-100">
                    <i class="mr-2 fas fa-image"></i>
                    Foto Profil
                </h2>
                <p class="mt-1 text-sm text-primary-700 dark:text-primary-100">Perbarui foto profil Anda</p>
            </div>

            <div class="p-6">
                
                <div class="flex flex-col items-center mb-6">
                    <div class="relative group">
                        <!--[if BLOCK]><![endif]--><?php if($currentPhoto): ?>
                            <img src="<?php echo e(Storage::url($currentPhoto)); ?>"
                                 alt="Foto Profil"
                                 class="object-cover w-32 h-32 border-4 border-gray-200 rounded-full dark:border-gray-600">
                            <button wire:click="deletePhoto"
                                    wire:confirm="Apakah Anda yakin ingin menghapus foto profil?"
                                    class="absolute bottom-0 right-0 p-2 text-white transition-all duration-200 bg-red-500 rounded-full opacity-0 group-hover:opacity-100 hover:bg-red-600">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        <?php else: ?>
                            <div class="flex items-center justify-center w-32 h-32 border-4 border-gray-200 rounded-full bg-gray-50 dark:bg-gray-700 dark:border-gray-600">
                                <i class="text-4xl text-gray-400 fas fa-user dark:text-gray-500"></i>
                            </div>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                    <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">
                        <?php echo e($currentPhoto ? 'Foto profil saat ini' : 'Belum ada foto profil'); ?>

                    </p>
                </div>

                
                <form wire:submit.prevent="updatePhoto">
                    <div class="space-y-4">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                <i class="mr-1 fas fa-upload"></i>
                                Pilih Foto Baru
                            </label>
                            <input type="file"
                                   wire:model="newPhoto"
                                   accept="image/*"
                                   class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['newPhoto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-xs text-red-600 dark:text-red-400"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                JPG, PNG atau JPEG (Max. 2MB)
                            </p>
                        </div>

                        
                        <!--[if BLOCK]><![endif]--><?php if($newPhoto): ?>
                            <div class="p-4 border-2 border-green-200 rounded-lg bg-green-50 dark:bg-green-900/20 dark:border-green-800">
                                <p class="mb-2 text-sm font-medium text-green-800 dark:text-green-300">
                                    <i class="mr-1 fas fa-eye"></i>
                                    Preview Foto Baru:
                                </p>
                                <img src="<?php echo e($newPhoto->temporaryUrl()); ?>"
                                     alt="Preview"
                                     class="object-cover w-24 h-24 mx-auto border-2 border-green-300 rounded-full">
                            </div>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                        <button type="submit"
                                wire:loading.attr="disabled"
                                wire:target="newPhoto, updatePhoto"
                                class="w-full px-4 py-3 font-medium text-white transition-all duration-200 rounded-lg bg-primary-600 hover:bg-primary-700 hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                            <span wire:loading.remove wire:target="updatePhoto">
                                <i class="mr-2 fas fa-save"></i>
                                Simpan Foto Baru
                            </span>
                            <span wire:loading wire:target="updatePhoto">
                                <i class="mr-2 fas fa-spinner fa-spin"></i>
                                Menyimpan...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        
        <div class="overflow-hidden transition-shadow duration-300 bg-white shadow-lg dark:bg-gray-800 rounded-2xl hover:shadow-xl">
            <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-success-600 to-success-700 dark:border-gray-700">
                <h2 class="flex items-center text-xl font-semibold text-success-700  dark:text-primary-100"">
                    <i class="mr-2 fas fa-lock"></i>
                    Ubah Password
                </h2>
                <p class="mt-1 text-sm text-primary-500 dark:text-primary-100">Perbarui password untuk keamanan akun</p>
            </div>

            <div class="p-6">
                <form wire:submit.prevent="updatePassword">
                    <div class="space-y-4">
                        
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-800 dark:text-gray-200">
                                <i class="mr-1 fas fa-key"></i>
                                Password Saat Ini
                            </label>
                            <input type="password"
                                   wire:model="current_password"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-success-500 focus:border-transparent dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                   placeholder="Masukkan password saat ini">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-xs text-red-600 dark:text-red-400"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-800 dark:text-gray-200">
                                <i class="mr-1 fas fa-lock"></i>
                                Password Baru
                            </label>
                            <input type="password"
                                   wire:model="new_password"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-success-500 focus:border-transparent dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                   placeholder="Minimal 8 karakter">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['new_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-xs text-red-600 dark:text-red-400"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-800 dark:text-gray-200">
                                <i class="mr-1 fas fa-check-circle"></i>
                                Konfirmasi Password Baru
                            </label>
                            <input type="password"
                                   wire:model="new_password_confirmation"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-success-500 focus:border-transparent dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                   placeholder="Ulangi password baru">
                        </div>

                        
                        <div class="p-3 border-l-4 border-yellow-400 bg-yellow-50 dark:bg-yellow-900/20">
                            <p class="mb-1 text-xs font-semibold text-yellow-800 dark:text-yellow-200">
                                <i class="mr-1 fas fa-info-circle"></i>
                                Persyaratan Password:
                            </p>
                            <ul class="text-xs text-yellow-800 list-disc list-inside dark:text-yellow-200">
                                <li>Minimal 8 karakter</li>
                                <li>Password baru dan konfirmasi harus sama</li>
                            </ul>
                        </div>

            <button type="submit"
                wire:loading.attr="disabled"
                wire:target="updatePassword"
                class="w-full px-4 py-3 font-medium text-white transition-all duration-200 rounded-lg bg-primary-600 hover:bg-primary-700 hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                            <span wire:loading.remove wire:target="updatePassword">
                                <i class="mr-2 fas fa-shield-alt"></i>
                                Perbarui Password
                            </span>
                            <span wire:loading wire:target="updatePassword">
                                <i class="mr-2 fas fa-spinner fa-spin"></i>
                                Memperbarui...
                            </span>
                        </button>

                        
                        <a href="<?php echo e(route('dashboard')); ?>"
                           class="w-full inline-block mt-3 px-4 py-3 font-medium text-center rounded-lg transition-all duration-200
                           bg-gray-200 text-gray-800 hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-100 dark:hover:bg-gray-600">
                            <i class="mr-2 fas fa-arrow-left"></i>
                            Kembali ke Dashboard
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <div class="p-6 mt-6 border-l-4 border-blue-500 bg-blue-50 dark:bg-blue-900/20 rounded-xl">
        <div class="flex items-start">
            <div class="shrink-0">
                <i class="text-2xl text-blue-500 fas fa-info-circle dark:text-blue-400"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-blue-800 dark:text-blue-200">Informasi Penting</h3>
                <div class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                    <ul class="pl-5 space-y-1 list-disc">
                        <li class="text-blue-700 dark:text-blue-200">Foto profil akan digunakan pada Kartu Anggota (KTA) Anda</li>
                        <li class="text-blue-700 dark:text-blue-200">Pastikan foto yang diunggah jelas dan profesional</li>
                        <li class="text-blue-700 dark:text-blue-200">Setelah mengubah password, Anda akan tetap login di perangkat ini</li>
                        <li class="text-blue-700 dark:text-blue-200">Gunakan password yang kuat dan unik untuk keamanan akun</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH E:\LocalWeb\ktapgri\resources\views/livewire/settings.blade.php ENDPATH**/ ?>