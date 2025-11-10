<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name')); ?> - Daftar Anggota</title>

    <!-- Early dark mode detection -->
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="h-full bg-gradient-to-br from-primary-50 via-white to-gray-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 transition-colors duration-300">


    <!-- Main Content -->
    <main class="flex-1 min-h-screen flex items-center justify-center p-4 py-8">
        <div class="w-full max-w-md mx-auto">
            <!-- Registration Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden animate-fade-in">
                <!-- Card Header -->
                <div class="bg-gradient-to-r from-primary-500 to-primary-600 p-6 text-white text-center">
                    <div class="animate-float mb-4">
                        <i class="fas fa-user-plus text-4xl opacity-80"></i>
                    </div>
                    <h2 class="text-2xl font-bold mb-2">Bergabung dengan PGRI</h2>
                    <p class="text-sm opacity-90">Daftar sebagai anggota Persatuan Guru Indonesia</p>
                </div>

                <div class="p-8">
                    <form id="registrationForm" class="space-y-6">
                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </div>
                                <input type="email" id="email" name="email" required
                                       class="pl-10 w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white"
                                       placeholder="nama@email.com">
                            </div>
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Password <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </div>
                                <input type="password" id="password" name="password" required
                                       class="pl-10 pr-10 w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white"
                                       placeholder="Minimal 8 karakter">
                                <button type="button" onclick="togglePassword('password')" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i class="fas fa-eye text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors"></i>
                                </button>
                            </div>
                            <div class="mt-2" id="passwordStrength"></div>
                        </div>

                        <!-- NIK -->
                        <div>
                            <label for="nik" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                NIK <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-id-badge text-gray-400"></i>
                                </div>
                                <input type="text" id="nik" name="nik" required maxlength="16"
                                       class="pl-10 w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white"
                                       placeholder="16 digit NIK">
                            </div>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Nomor Induk Kependudukan</p>
                        </div>

                        <!-- Nama Lengkap -->
                        <div>
                            <label for="nama_lengkap" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user text-gray-400"></i>
                                </div>
                                <input type="text" id="nama_lengkap" name="nama_lengkap" required
                                       class="pl-10 w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white"
                                       placeholder="Sesuai KTP">
                            </div>
                        </div>

                        <!-- Nomor HP -->
                        <div>
                            <label for="hp" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Nomor HP <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-phone text-gray-400"></i>
                                </div>
                                <input type="tel" id="hp" name="hp" required
                                       class="pl-10 w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white"
                                       placeholder="08xx-xxxx-xxxx">
                            </div>
                        </div>

                        <!-- Info Box -->
                        <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 border border-blue-200 dark:border-blue-800">
                            <div class="flex items-start">
                                <i class="fas fa-info-circle text-blue-600 dark:text-blue-400 mt-0.5 mr-3"></i>
                                <div>
                                    <p class="text-sm font-medium text-blue-900 dark:text-blue-300 mb-1">Data Lengkap Akan Dilengkapi Nanti</p>
                                    <p class="text-xs text-blue-700 dark:text-blue-400">Setelah registrasi, Anda akan diminta untuk melengkapi data pribadi, pekerjaan, dan mengunggah dokumen di dashboard.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Terms and reCAPTCHA -->
                        <div>
                            <div class="flex items-start mb-4">
                                <input id="terms" name="terms" type="checkbox" required
                                       class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 dark:border-gray-600 rounded mt-1">
                                <label for="terms" class="ml-3 block text-sm text-gray-700 dark:text-gray-300">
                                    Saya menyetujui <a href="#" class="text-primary-600 dark:text-primary-400 hover:underline">Syarat dan Ketentuan</a>
                                    serta <a href="#" class="text-primary-600 dark:text-primary-400 hover:underline">Kebijakan Privasi</a>
                                </label>
                            </div>

                            <!-- Google reCAPTCHA -->
                            <div class="flex justify-center mb-4">
                                <div class="g-recaptcha" data-sitekey="YOUR_RECAPTCHA_SITE_KEY"></div>
                            </div>

                            <div id="recaptchaError" class="hidden text-red-500 text-sm text-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                Please verify you are not a robot
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="submitBtn"
                                class="w-full px-4 py-3 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-medium rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-user-plus mr-2"></i>
                            <span id="submitBtnText">Daftar Sekarang</span>
                        </button>
                    </form>

                    <!-- Login Link -->
                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Sudah punya akun?
                            <a href="<?php echo e(route('login')); ?>" class="text-primary-600 dark:text-primary-400 hover:underline font-medium">
                                Masuk di sini
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Password toggle script -->
    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const type = field.getAttribute('type') === 'password' ? 'text' : 'password';
            field.setAttribute('type', type);

            const icon = field.parentElement.querySelector('.fa-eye, .fa-eye-slash');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        }
    </script>
</body>
</html>
<?php /**PATH E:\LocalWeb\ktapgri\resources\views/auth/register.blade.php ENDPATH**/ ?>