@if($hasKtaCard && $ktaCard)
<!-- KTA Card Status -->
<div class="mb-8 overflow-hidden bg-white shadow-xl dark:bg-gray-800 rounded-2xl animate-slide-up">
    <div class="p-6 text-white bg-gradient-to-r from-emerald-500 to-teal-600">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <i class="mr-3 text-3xl fas fa-id-card"></i>
                <div>
                    <h3 class="text-xl font-bold">Status Kartu KTA</h3>
                    <p class="opacity-90">Informasi kartu keanggotaan Anda</p>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('kta.download') }}" class="px-3 py-2 text-sm transition-all rounded-lg bg-white/20 backdrop-blur-sm hover:bg-white/30">
                    <i class="mr-1 fas fa-download"></i>Unduh
                </a>
            </div>
        </div>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
            <!-- Nomor KTA -->
            <div class="p-6 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 rounded-xl">
                <div class="flex items-center mb-3">
                    <div class="flex items-center justify-center w-10 h-10 mr-3 bg-blue-100 rounded-lg dark:bg-blue-900/30">
                        <i class="text-blue-600 fas fa-hashtag dark:text-blue-400"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 dark:text-white">Nomor KTA</h4>
                </div>
                <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $ktaCard->card_number }}</p>
            </div>

            <!-- Tanggal Terbit -->
            <div class="p-6 bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-xl">
                <div class="flex items-center mb-3">
                    <div class="flex items-center justify-center w-10 h-10 mr-3 bg-green-100 rounded-lg dark:bg-green-900/30">
                        <i class="text-green-600 fas fa-calendar-plus dark:text-green-400"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 dark:text-white">Tanggal Terbit</h4>
                </div>
                <p class="text-xl font-bold text-green-600 dark:text-green-400">{{ $ktaCard->issue_date?->format('d M Y') }}</p>
            </div>

            <!-- Tanggal Kadaluarsa -->
            <div class="p-6 bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 rounded-xl">
                <div class="flex items-center mb-3">
                    <div class="flex items-center justify-center w-10 h-10 mr-3 rounded-lg bg-amber-100 dark:bg-amber-900/30">
                        <i class="fas fa-calendar-times text-amber-600 dark:text-amber-400"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 dark:text-white">Tanggal Kadaluarsa</h4>
                </div>
                <p class="text-xl font-bold text-amber-600 dark:text-amber-400">{{ $ktaCard->expiry_date?->format('d M Y') }}</p>
            </div>

            <!-- Status Kartu -->
            <div class="p-6 bg-gradient-to-br from-emerald-50 to-teal-50 dark:from-emerald-900/20 dark:to-teal-900/20 rounded-xl">
                <div class="flex items-center mb-3">
                    <div class="flex items-center justify-center w-10 h-10 mr-3 rounded-lg bg-emerald-100 dark:bg-emerald-900/30">
                        <i class="fas fa-check-circle text-emerald-600 dark:text-emerald-400"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 dark:text-white">Status Kartu</h4>
                </div>
                <span class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300">
                    <i class="mr-2 fas fa-check"></i>{{ ucfirst($ktaCard->status) }}
                </span>
            </div>
        </div>

        <!-- Info -->
        <div class="p-4 mt-6 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 rounded-xl dark:border-blue-800">
            <div class="flex items-center">
                <i class="mr-3 text-blue-600 fas fa-info-circle dark:text-blue-400"></i>
                <div>
                    <p class="text-sm font-medium text-blue-900 dark:text-blue-300">Kartu KTA Anda Aktif</p>
                    <p class="text-xs text-blue-700 dark:text-blue-400">Kartu berlaku hingga {{ $ktaCard->expiry_date?->format('d M Y') }}. Perpanjang sebelum masa aktif habis.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
