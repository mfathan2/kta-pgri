@if($showQRCode)
<!-- QR Code Modal -->
<div class="fixed inset-0 z-50 w-full h-full overflow-y-auto bg-gray-600 bg-opacity-50">
    <div class="relative p-5 mx-auto bg-white border shadow-2xl top-20 w-96 rounded-2xl dark:bg-gray-800 animate-scale-in">
        <div class="flex items-center justify-between p-6 mb-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center">
                <div class="flex items-center justify-center w-10 h-10 mr-3 rounded-lg bg-primary-100 dark:bg-primary-900/30">
                    <i class="text-xl fas fa-qrcode text-primary-600 dark:text-primary-400"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">QR Code KTA</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Scan untuk verifikasi keanggotaan</p>
                </div>
            </div>
            <button wire:click="$toggle('showQRCode')" class="text-gray-400 transition-colors hover:text-gray-600 dark:hover:text-gray-300">
                <i class="text-xl fas fa-times"></i>
            </button>
        </div>

        <div class="p-6 text-center">
            <div class="inline-block p-4 bg-white rounded-lg">
                <img src="{{ $member->qr_code_url }}" alt="QR Code KTA" class="w-64 h-64">
            </div>
            <div class="mt-4">
                <p class="mb-2 text-sm text-gray-600 dark:text-gray-400">{{ $user->name }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">NPA: {{ $member->npa }}</p>
            </div>
            <div class="mt-6">
                <button wire:click="$toggle('showQRCode')" class="px-6 py-2 text-white transition-all rounded-lg shadow bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 hover:shadow-lg">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endif
