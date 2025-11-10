<!-- Data Status Card -->
<div class="mb-8 overflow-hidden bg-white shadow-xl dark:bg-gray-800 rounded-2xl animate-slide-up">
    <div class="p-6 text-white bg-gradient-to-r from-primary-500 to-primary-600">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <i class="mr-3 text-3xl fas fa-database"></i>
                <div>
                    <h3 class="text-xl font-bold">Status Data Keanggotaan</h3>
                    <p class="opacity-90">Terakhir diperbarui: {{ $member->updated_at }}</p>
                </div>
            </div>
            <div class="flex space-x-2">
                <button wire:click="$set('activeModal', 'personal')" class="px-3 py-2 text-sm transition-all rounded-lg bg-white/20 backdrop-blur-sm hover:bg-white/30">
                    <i class="mr-1 fas fa-user"></i>Data Pribadi
                </button>
                <button wire:click="$set('activeModal', 'work')" class="px-3 py-2 text-sm transition-all rounded-lg bg-white/20 backdrop-blur-sm hover:bg-white/30">
                    <i class="mr-1 fas fa-briefcase"></i>Data Pekerjaan
                </button>
                <button wire:click="$set('activeModal', 'document')" class="px-3 py-2 text-sm transition-all rounded-lg bg-white/20 backdrop-blur-sm hover:bg-white/30">
                    <i class="mr-1 fas fa-file-alt"></i>Dokumen
                </button>
            </div>
        </div>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            <!-- Data Pribadi Status -->
            <x-dashboard.status-card
                title="Data Pribadi"
                description="NIK, alamat, kontak"
                icon="user"
                :complete="$member->personal_data_complete"
                modalType="personal"
                colorFrom="blue"
                colorTo="indigo"
                iconColor="primary"
            />

            <!-- Data Pekerjaan Status -->
            <x-dashboard.status-card
                title="Data Pekerjaan"
                description="Instansi, jabatan, status"
                icon="briefcase"
                :complete="$member->work_data_complete"
                modalType="work"
                colorFrom="green"
                colorTo="emerald"
                iconColor="success"
            />

            <!-- Dokumen Status -->
            <x-dashboard.status-card
                title="Dokumen"
                description="Foto, KTP, sertifikat"
                icon="file-alt"
                :complete="$member->documents_complete"
                modalType="document"
                colorFrom="purple"
                colorTo="pink"
                iconColor="purple"
            />

            <!-- Status Keanggotaan -->
            <div class="relative group">
                <div class="p-6 transition-all border-2 border-transparent cursor-pointer bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 rounded-xl hover:shadow-lg hover:border-amber-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-amber-100 dark:bg-amber-900/30">
                            <i class="text-xl fas fa-badge-check text-amber-600 dark:text-amber-400"></i>
                        </div>
                        <span class="px-2 py-1 bg-{{ $member->status === 'Aktif' ? 'success' : 'amber' }}-100 text-{{ $member->status === 'Aktif' ? 'success' : 'amber' }}-700 dark:bg-{{ $member->status === 'Aktif' ? 'success' : 'amber' }}-900/30 dark:text-{{ $member->status === 'Aktif' ? 'success' : 'amber' }}-400 text-xs rounded-full">
                            <i class="fas fa-{{ $member->status === 'Aktif' ? 'check' : 'exclamation' }} mr-1"></i>{{ $member->status }}
                        </span>
                    </div>
                    <h4 class="mb-2 font-semibold text-gray-900 dark:text-white">Keanggotaan</h4>
                    <p class="mb-3 text-sm text-gray-600 dark:text-gray-400">Status, KTA, iuran</p>
                    <button class="text-sm font-medium text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 group-hover:underline">
                        <i class="mr-1 fas fa-info-circle"></i>Detail
                    </button>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="p-4 mt-6 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 rounded-xl dark:border-blue-800">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="mr-3 text-blue-600 fas fa-info-circle dark:text-blue-400"></i>
                    <div>
                        <p class="text-sm font-medium text-blue-900 dark:text-blue-300">Perubahan Data Memerlukan Verifikasi</p>
                        <p class="text-xs text-blue-700 dark:text-blue-400">Setiap perubahan data akan diverifikasi oleh admin dalam 1-3 hari kerja</p>
                    </div>
                </div>
                <button class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300">
                    Pelajari Lebih Lanjut <i class="ml-1 fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</div>
