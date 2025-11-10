<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title><?php echo e($title ?? 'PGRI - Persatuan Guru Republik Indonesia'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>

<body class="h-full transition-colors duration-300 bg-gray-50 dark:bg-gray-900">
    <!-- Top Bar -->
    <div class="py-2 text-white bg-primary-600">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex items-center justify-between text-sm">
                <div class="flex items-center space-x-4">
                    <span><i class="mr-1 fas fa-phone"></i> (021) 3908394</span>
                    <span><i class="mr-1 fas fa-envelope"></i> info@pgri.or.id</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="#" class="transition-colors hover:text-primary-200"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="transition-colors hover:text-primary-200"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="transition-colors hover:text-primary-200"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="transition-colors hover:text-primary-200"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Header -->
    <header class="sticky top-0 z-40 bg-white shadow-lg dark:bg-gray-800">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex items-center justify-between py-4">
                <div class="flex items-center">
                    <img src="https://placehold.co/50x50/3b82f6/ffffff?text=PGRI" alt="Logo PGRI" class="w-12 h-12 rounded-lg">
                    <div class="ml-3">
                        <h1 class="text-xl font-bold text-gray-900 dark:text-white">PGRI</h1>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Persatuan Guru Republik Indonesia</p>
                    </div>
                </div>

                <!-- Desktop Navigation -->
                <nav class="items-center hidden space-x-1 lg:flex">
                    <a href="#beranda" class="px-4 py-2 text-sm font-medium rounded-lg nav-link text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-900/20">
                        <i class="mr-1 fas fa-home"></i>Beranda
                    </a>
                    <a href="#cari-anggota" class="px-4 py-2 text-sm font-medium text-gray-700 transition-colors rounded-lg nav-link dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <i class="mr-1 fas fa-search"></i>Cari Anggota
                    </a>
                    <a href="#pengurus" class="px-4 py-2 text-sm font-medium text-gray-700 transition-colors rounded-lg nav-link dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <i class="mr-1 fas fa-users"></i>Pengurus
                    </a>
                    <a href="#statistik" class="px-4 py-2 text-sm font-medium text-gray-700 transition-colors rounded-lg nav-link dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <i class="mr-1 fas fa-chart-bar"></i>Statistik
                    </a>
                    <a href="#unduh" class="px-4 py-2 text-sm font-medium text-gray-700 transition-colors rounded-lg nav-link dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <i class="mr-1 fas fa-download"></i>Unduh
                    </a>
                    <a href="#tentang" class="px-4 py-2 text-sm font-medium text-gray-700 transition-colors rounded-lg nav-link dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <i class="mr-1 fas fa-info-circle"></i>Tentang
                    </a>
                </nav>

                <!-- Auth Buttons -->
                <div class="items-center hidden ml-4 space-x-3 lg:flex">
                    <?php if(auth()->guard()->check()): ?>
                        <!-- User is logged in - show dropdown like dashboard -->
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
                                    <a href="<?php echo e(route('dashboard')); ?>" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                        <i class="mr-2 fas fa-tachometer-alt"></i>Dashboard
                                    </a>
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
                    <?php else: ?>
                        <!-- User is not logged in - show Register & Login buttons -->
                        <a href="<?php echo e(route('register')); ?>" class="px-4 py-2 text-sm font-medium transition-colors border rounded-lg text-primary-600 dark:text-primary-400 border-primary-600 dark:border-primary-400 hover:bg-primary-50 dark:hover:bg-primary-900/20">
                            Daftar
                        </a>
                        <a href="<?php echo e(route('login')); ?>" class="px-4 py-2 text-sm font-medium text-white transition-colors rounded-lg bg-primary-600 dark:bg-primary-500 hover:bg-primary-700 dark:hover:bg-primary-600">
                            Masuk
                        </a>
                        <button id="darkModeToggle" class="p-2 text-gray-500 transition-colors rounded-lg hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700">
                            <i class="fas fa-moon dark:hidden"></i>
                            <i class="hidden fas fa-sun dark:block"></i>
                        </button>
                    <?php endif; ?>
                </div>

                <!-- Mobile menu button -->
                <div class="flex items-center space-x-2 lg:hidden">
                    <button id="darkModeToggleMobile" class="p-2 text-gray-500 transition-colors rounded-lg hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700">
                        <i class="fas fa-moon dark:hidden"></i>
                        <i class="hidden fas fa-sun dark:block"></i>
                    </button>
                    <button id="mobileMenuButton" class="p-2 text-gray-500 transition-colors rounded-lg hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div id="mobileMenu" class="hidden border-t border-gray-200 lg:hidden dark:border-gray-700">
            <div class="px-4 py-3 space-y-1">
                <a href="#beranda" class="block px-3 py-2 text-base font-medium rounded-lg text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-900/20">
                    <i class="mr-2 fas fa-home"></i>Beranda
                </a>
                <a href="#cari-anggota" class="block px-3 py-2 text-base font-medium text-gray-700 rounded-lg dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                    <i class="mr-2 fas fa-search"></i>Cari Anggota
                </a>
                <a href="#pengurus" class="block px-3 py-2 text-base font-medium text-gray-700 rounded-lg dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                    <i class="mr-2 fas fa-users"></i>Pengurus
                </a>
                <a href="#statistik" class="block px-3 py-2 text-base font-medium text-gray-700 rounded-lg dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                    <i class="mr-2 fas fa-chart-bar"></i>Statistik
                </a>
                <a href="#unduh" class="block px-3 py-2 text-base font-medium text-gray-700 rounded-lg dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                    <i class="mr-2 fas fa-download"></i>Unduh
                </a>
                <a href="#tentang" class="block px-3 py-2 text-base font-medium text-gray-700 rounded-lg dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                    <i class="mr-2 fas fa-info-circle"></i>Tentang
                </a>
                <div class="mt-4 space-y-2">
                    <?php if(auth()->guard()->check()): ?>
                        <!-- User is logged in - show user info and dashboard button -->
                        <div class="flex items-center px-3 py-2 space-x-3 rounded-lg bg-gray-50 dark:bg-gray-700">
                            <?php
                                $member = \App\Models\MemberProfile::where('user_id', auth()->id())->first();
                                $photoUrl = $member && $member->foto
                                    ? Storage::url($member->foto)
                                    : 'https://placehold.co/40x40/64748b/ffffff?text=' . substr(auth()->user()->name, 0, 2);
                            ?>
                            <img class="object-cover w-10 h-10 border-2 border-primary-300 rounded-full dark:border-primary-600"
                                 src="<?php echo e($photoUrl); ?>"
                                 alt="<?php echo e(auth()->user()->name); ?>">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white"><?php echo e(auth()->user()->name); ?></p>
                                <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e(auth()->user()->email); ?></p>
                            </div>
                        </div>
                        <a href="<?php echo e(route('dashboard')); ?>" class="block w-full px-3 py-2 text-sm font-medium text-center text-white rounded-lg bg-primary-600 dark:bg-primary-500 hover:bg-primary-700 dark:hover:bg-primary-600">
                            <i class="mr-1 fas fa-tachometer-alt"></i>Dashboard
                        </a>
                    <?php else: ?>
                        <!-- User is not logged in - show register & login buttons -->
                        <a href="<?php echo e(route('register')); ?>" class="block w-full px-3 py-2 text-sm font-medium text-center border rounded-lg text-primary-600 dark:text-primary-400 border-primary-600 dark:border-primary-400 hover:bg-primary-50 dark:hover:bg-primary-900/20">
                            Daftar
                        </a>
                        <a href="<?php echo e(route('login')); ?>" class="block w-full px-3 py-2 text-sm font-medium text-center text-white rounded-lg bg-primary-600 dark:bg-primary-500 hover:bg-primary-700 dark:hover:bg-primary-600">
                            Masuk
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <?php echo e($slot); ?>


    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>


        <!-- Footer -->
    <footer class="text-white bg-gray-900">
        <div class="px-4 py-12 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-4">
                <div>
                    <div class="flex items-center mb-4">
                        <img src="https://placehold.co/40x40/ffffff/3b82f6?text=PGRI" alt="Logo PGRI" class="w-10 h-10 rounded-lg">
                        <h3 class="ml-3 text-lg font-bold">PGRI</h3>
                    </div>
                    <p class="text-sm text-gray-400">Persatuan Guru Republik Indonesia</p>
                    <div class="flex mt-4 space-x-3">
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="mb-4 text-lg font-semibold">Tautan Cepat</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="transition-colors hover:text-white">Tentang PGRI</a></li>
                        <li><a href="#" class="transition-colors hover:text-white">Sejarah</a></li>
                        <li><a href="#" class="transition-colors hover:text-white">Visi & Misi</a></li>
                        <li><a href="#" class="transition-colors hover:text-white">Struktur Organisasi</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="mb-4 text-lg font-semibold">Layanan</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="transition-colors hover:text-white">Pendaftaran Anggota</a></li>
                        <li><a href="#" class="transition-colors hover:text-white">Verifikasi Anggota</a></li>
                        <li><a href="#" class="transition-colors hover:text-white">Download KTA</a></li>
                        <li><a href="#" class="transition-colors hover:text-white">Bantuan</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="mb-4 text-lg font-semibold">Kontak</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><i class="mr-2 fas fa-map-marker-alt"></i>Jl. Tanah Abang Raya No. 23, Jakarta Pusat</li>
                        <li><i class="mr-2 fas fa-phone"></i>(021) 3908394</li>
                        <li><i class="mr-2 fas fa-envelope"></i>info@pgri.or.id</li>
                    </ul>
                </div>
            </div>
            <div class="pt-8 mt-8 text-sm text-center text-gray-400 border-t border-gray-800">
                <p>&copy; 2023 Persatuan Guru Indonesia (PGRI). All rights reserved.</p>
            </div>
        </div>
    </footer>


</body>
</html>
<?php /**PATH E:\LocalWeb\ktapgri\resources\views/components/layouts/app.blade.php ENDPATH**/ ?>