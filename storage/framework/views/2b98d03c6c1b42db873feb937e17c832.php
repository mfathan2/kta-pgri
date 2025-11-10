<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name')); ?> - Masuk</title>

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
            <!-- Login Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden animate-fade-in">
                <!-- Card Header -->
                <div class="bg-gradient-to-r from-primary-500 to-primary-600 p-6 text-white text-center">
                    <div class="animate-float mb-4">
                        <i class="fas fa-sign-in-alt text-4xl opacity-80"></i>
                    </div>
                    <h2 class="text-2xl font-bold mb-2">Masuk ke Akun PGRI</h2>
                    <p class="text-sm opacity-90">Masukkan email dan password Anda</p>
                </div>

                <div class="p-8">
<form id="loginForm" method="POST" action="<?php echo e(route('login')); ?>" class="space-y-6">
    <?php echo csrf_field(); ?>
    <?php if($errors->any()): ?>
        <div class="mb-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Login gagal!</strong>
                <ul class="mt-2 mb-0 text-sm">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

                        <!-- Email -->
                        <!-- NPA atau Email -->
<div>
    <label for="login" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
        NPA atau Email
    </label>
    <div class="relative">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <i class="fas fa-id-card text-gray-400"></i>
        </div>
        <input type="text" id="login" name="login" required autofocus
               class="pl-10 w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white"
               placeholder="NPA atau Email" value="<?php echo e(old('login')); ?>">
    </div>
</div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Password
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </div>
                                <input type="password" id="password" name="password" required
                                       class="pl-10 pr-10 w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white"
                                       placeholder="Password Anda">
                                <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i class="fas fa-eye text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="flex items-center text-sm text-gray-700 dark:text-gray-300">
                                <input type="checkbox" name="remember" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 dark:border-gray-600 rounded">
                                <span class="ml-2">Ingat saya</span>
                            </label>

                            <div class="text-sm">
                                <?php if(Route::has('password.request')): ?>
                                    <a href="<?php echo e(route('password.request')); ?>" class="text-primary-600 dark:text-primary-400 hover:underline">Lupa password?</a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="submitBtn"
                                class="w-full px-4 py-3 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-medium rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            <span id="submitBtnText">Masuk</span>
                        </button>
                    </form>

                    <!-- Register Link -->
                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Belum punya akun?
                            <a href="<?php echo e(route('register')); ?>" class="text-primary-600 dark:text-primary-400 hover:underline font-medium">
                                Daftar di sini
                            </a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Optional small info/footer -->
            <div class="mt-8 text-center text-sm text-gray-500 dark:text-gray-400">
                <p>© <?php echo e(date('Y')); ?> Persatuan Guru Indonesia (PGRI).</p>
            </div>
        </div>
    </main>

    <?php $__env->startPush('scripts'); ?>
    <script>
        // Password visibility toggle (login page)
        (function(){
            const toggle = document.getElementById('togglePassword');
            const input = document.getElementById('password');
            if (!toggle || !input) return;
            toggle.addEventListener('click', function(){
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                this.querySelector('i').classList.toggle('fa-eye');
                this.querySelector('i').classList.toggle('fa-eye-slash');
            });
        })();
    </script>
    <?php $__env->stopPush(); ?>

    <!-- Password toggle script -->
    <script>
        function togglePassword() {
            const field = document.getElementById('password');
            const type = field.getAttribute('type') === 'password' ? 'text' : 'password';
            field.setAttribute('type', type);

            const icon = field.parentElement.querySelector('.fa-eye, .fa-eye-slash');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        }
    </script>
</body>
</html>
<?php /**PATH E:\LocalWeb\ktapgri\resources\views/auth/login.blade.php ENDPATH**/ ?>