<!-- Welcome Section with KTA Download -->
<div class="relative p-6 mb-8 overflow-hidden text-white shadow-xl bg-gradient-to-r from-success-500 to-emerald-600 rounded-2xl animate-fade-in">
    <div class="absolute top-0 right-0 w-64 h-64 -mt-32 -mr-32 bg-white rounded-full opacity-10"></div>
    <div class="relative z-10">
        <div class="flex flex-col items-center justify-between md:flex-row">
            <div>
                <div class="flex items-center mb-2">
                    <span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full bg-white/20 backdrop-blur-sm">
                        <i class="mr-1 fas fa-check-circle"></i>
                        {{ $member->status }}
                    </span>
                </div>
                <h2 class="mb-2 text-2xl font-bold">Selamat Datang, {{ $user->name ?? 'Pengguna' }}!</h2>
                <p class="opacity-90">NPA: {{ $member->npa ?? '-' }} | Masa Berlaku: {{ $member->expiry_date ?? '-' }}</p>
            </div>
            <div class="flex mt-4 space-x-3 md:mt-0">
                <a href="{{ route('kta.download') }}" class="px-4 py-2 font-medium transition-all transform bg-white rounded-lg shadow-lg text-success-600 hover:bg-gray-100 hover:scale-105">
                    <i class="mr-2 fas fa-download"></i>Unduh KTA Digital
                </a>
                <button wire:click="$toggle('showQRCode')" class="px-4 py-2 font-medium text-white transition-all rounded-lg bg-white/20 backdrop-blur-sm hover:bg-white/30">
                    <i class="mr-2 fas fa-qrcode"></i>QR KTA
                </button>
            </div>
        </div>
    </div>
</div>
