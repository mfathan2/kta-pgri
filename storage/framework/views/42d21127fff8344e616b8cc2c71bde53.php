<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title ?? 'Dashboard'); ?></title>


    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="h-full transition-colors duration-300 bg-gradient-to-br from-primary-50 via-white to-success-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="flex flex-col min-h-screen">
        <!-- Header -->
        <header class="sticky top-0 z-40 border-b shadow-sm bg-white/80 dark:bg-gray-800/80 backdrop-blur-md border-gray-200/50 dark:border-gray-700/50">
            <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="flex items-center justify-between py-4">
                    <div class="flex items-center">
                        <img src="https://placehold.co/40x40/3b82f6/ffffff?text=PGRI" alt="Logo PGRI" class="w-10 h-10 rounded-lg">
                        <h1 class="ml-3 text-xl font-bold text-gray-900 dark:text-white">Portal Keanggotaan PGRI</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <button class="relative p-2 text-gray-500 transition-colors rounded-lg hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700">
                                <i class="fas fa-bell"></i>
                                <span class="absolute block w-2 h-2 bg-red-500 rounded-full top-1 right-1 animate-pulse"></span>
                            </button>
                        </div>
                        <button id="darkModeToggle" class="p-2 text-gray-500 transition-colors rounded-lg hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700">
                            <i class="fas fa-moon dark:hidden"></i>
                            <i class="hidden fas fa-sun dark:block"></i>
                        </button>
                        <div class="relative">
                            <button class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500" id="userMenuButton">
                                <?php
                                    $member = \App\Models\MemberProfile::where('user_id', auth()->id())->first();
                                    $photoUrl = $member && $member->foto
                                        ? Storage::url($member->foto)
                                        : 'https://placehold.co/40x40/64748b/ffffff?text=' . substr(auth()->user()->name, 0, 2);
                                ?>
                                <img class="object-cover w-8 h-8 border-2 border-gray-300 rounded-full dark:border-gray-600"
                                     src="<?php echo e($photoUrl); ?>"
                                     alt="<?php echo e(auth()->user()->name); ?>">
                                <span class="ml-2 font-medium text-gray-700 dark:text-gray-300"><?php echo e(auth()->user()->name); ?></span>
                                <i class="ml-1 text-xs text-gray-500 fas fa-chevron-down dark:text-gray-400"></i>
                            </button>
                            <div id="userMenu" class="absolute right-0 z-50 hidden w-48 mt-2 origin-top-right bg-white divide-y divide-gray-100 rounded-md shadow-lg dark:bg-gray-800 ring-1 ring-black ring-opacity-5 dark:divide-gray-700">
                                <div class="py-1">
                                    <a href="<?php echo e(route('settings')); ?>" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                        <i class="mr-2 fas fa-cog"></i>Pengaturan Akun
                                    </a>
                                    <hr class="my-1 border-gray-200 dark:border-gray-700">
                                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="w-full px-4 py-2 text-sm text-left text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                            <i class="mr-2 fas fa-sign-out-alt"></i>Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-grow">
            <?php echo e($slot); ?>

        </main>

        <!-- Footer -->
        <footer class="mt-auto border-t bg-white/80 dark:bg-gray-800/80 backdrop-blur-md border-gray-200/50 dark:border-gray-700/50">
            <div class="px-4 py-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-500 dark:text-gray-400">© <?php echo e(date('Y')); ?> Persatuan Guru Indonesia (PGRI). All rights reserved.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>

    <script>
        // User menu toggle - wrapped to prevent re-declaration during Livewire navigation
        function initUserMenuDropdown() {
            const userMenu = document.getElementById('userMenu');
            const userMenuButton = document.getElementById('userMenuButton');
            if (userMenuButton && !userMenuButton.hasAttribute('data-menu-initialized')) {
                userMenuButton.setAttribute('data-menu-initialized', 'true');
                userMenuButton.addEventListener('click', function() {
                    userMenu.classList.toggle('hidden');
                });
                document.addEventListener('click', function(event) {
                    if (!userMenuButton.contains(event.target) && !userMenu.contains(event.target)) {
                        userMenu.classList.add('hidden');
                    }
                });
            }
        }
        document.addEventListener('livewire:navigated', initUserMenuDropdown);
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initUserMenuDropdown);
        } else {
            initUserMenuDropdown();
        }
    </script>
</body>
</html>
<?php /**PATH E:\LocalWeb\ktapgri\resources\views/components/layouts/dashboard.blade.php ENDPATH**/ ?>