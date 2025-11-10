<div>

    <!-- Hero Section -->
    <section id="beranda" class="relative bg-linear-to-br from-primary-600 via-primary-700 to-primary-800 text-white overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-white opacity-5 rounded-full -mr-48 -mt-48"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-white opacity-5 rounded-full -ml-32 -mb-32"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="animate-slide-right">
                    <h1 class="text-4xl lg:text-5xl font-bold mb-6">
                        KTA Digital PGRI
                    </h1>
                    <p class="text-xl mb-8 text-primary-100">
                        Aplikasi Kartu Tanda Anggota Persatuan Guru Republik Indonesia untuk registrasi dan pendataan anggota di seluruh Indonesia.
                    </p>
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                        <a href="<?php echo e(route('register')); ?>" class="px-8 py-3 bg-white text-primary-600 font-semibold rounded-lg hover:bg-gray-100 transform hover:scale-105 transition-all shadow-lg">
                            <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                        </a>
                        <a href="#unduh" class="px-8 py-3 bg-primary-500 text-white font-semibold rounded-lg hover:bg-primary-400 transform hover:scale-105 transition-all border border-primary-400">
                            <i class="fas fa-download mr-2"></i>Unduh Aplikasi
                        </a>
                    </div>
                </div>
                <div class="animate-float">
                    <img src="https://placehold.co/500x400/ffffff/3b82f6?text=KTA+Digital+App" alt="KTA Digital App" class="rounded-2xl shadow-2xl">
                </div>
            </div>
        </div>
    </section>

    <!-- Welcome Message Section -->
    <section class="py-16 bg-white dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-linear-to-r from-primary-50 to-secondary-50 dark:from-primary-900/20 dark:to-secondary-900/20 rounded-2xl p-8 lg:p-12">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Selamat Datang di KTA Digital PGRI</h2>
                <p class="text-lg text-gray-700 dark:text-gray-300">
                    KTA Digital PGRI adalah aplikasi resmi untuk pengelolaan keanggotaan PGRI secara digital.
                    Dengan aplikasi ini, anggota dapat dengan mudah:
                </p>
                <ul class="mt-4 space-y-2 text-gray-700 dark:text-gray-300">
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-primary-600 mt-1 mr-2"></i>
                        Mendaftar sebagai anggota baru PGRI
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-primary-600 mt-1 mr-2"></i>
                        Memperbarui data keanggotaan
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-primary-600 mt-1 mr-2"></i>
                        Mengakses KTA digital
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-primary-600 mt-1 mr-2"></i>
                        Mendapatkan informasi terbaru seputar PGRI
                    </li>
                </ul>
            </div>
        </div>
    </section>

</div>
<?php /**PATH E:\LocalWeb\ktapgri\resources\views/livewire/home.blade.php ENDPATH**/ ?>