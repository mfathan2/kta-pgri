<div class="flex-1 mx-auto">
<div class="px-4 py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">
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
                        <div class="relative group">
                            <div class="p-6 transition-all border-2 border-transparent cursor-pointer bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 rounded-xl hover:shadow-lg hover:border-primary-300">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-primary-100 dark:bg-primary-900/30">
                                        <i class="text-xl fas fa-user text-primary-600 dark:text-primary-400"></i>
                                    </div>
                                    <span class="px-2 py-1 bg-{{ $member->personal_data_complete ? 'success' : 'amber' }}-100 text-{{ $member->personal_data_complete ? 'success' : 'amber' }}-700 dark:bg-{{ $member->personal_data_complete ? 'success' : 'amber' }}-900/30 dark:text-{{ $member->personal_data_complete ? 'success' : 'amber' }}-400 text-xs rounded-full">
                                        <i class="fas fa-{{ $member->personal_data_complete ? 'check' : 'exclamation' }} mr-1"></i>{{ $member->personal_data_complete ? 'Lengkap' : 'Perlu Update' }}
                                    </span>
                                </div>
                                <h4 class="mb-2 font-semibold text-gray-900 dark:text-white">Data Pribadi</h4>
                                <p class="mb-3 text-sm text-gray-600 dark:text-gray-400">NIK, alamat, kontak</p>
                                <button wire:click="$set('activeModal', 'personal')" class="text-sm font-medium text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 group-hover:underline">
                                    <i class="mr-1 fas fa-edit"></i>Ubah Data
                                </button>
                            </div>
                        </div>

                        <!-- Data Pekerjaan Status -->
                        <div class="relative group">
                            <div class="p-6 transition-all border-2 border-transparent cursor-pointer bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-xl hover:shadow-lg hover:border-success-300">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-success-100 dark:bg-success-900/30">
                                        <i class="text-xl fas fa-briefcase text-success-600 dark:text-success-400"></i>
                                    </div>
                                    <span class="px-2 py-1 bg-{{ $member->work_data_complete ? 'success' : 'amber' }}-100 text-{{ $member->work_data_complete ? 'success' : 'amber' }}-700 dark:bg-{{ $member->work_data_complete ? 'success' : 'amber' }}-900/30 dark:text-{{ $member->work_data_complete ? 'success' : 'amber' }}-400 text-xs rounded-full">
                                        <i class="fas fa-{{ $member->work_data_complete ? 'check' : 'exclamation' }} mr-1"></i>{{ $member->work_data_complete ? 'Lengkap' : 'Perlu Update' }}
                                    </span>
                                </div>
                                <h4 class="mb-2 font-semibold text-gray-900 dark:text-white">Data Pekerjaan</h4>
                                <p class="mb-3 text-sm text-gray-600 dark:text-gray-400">Instansi, jabatan, status</p>
                                <button wire:click="$set('activeModal', 'work')" class="text-sm font-medium text-success-600 dark:text-success-400 hover:text-success-700 dark:hover:text-success-300 group-hover:underline">
                                    <i class="mr-1 fas fa-edit"></i>Ubah Data
                                </button>
                            </div>
                        </div>

                        <!-- Dokumen Status -->
                        <div class="relative group">
                            <div class="p-6 transition-all border-2 border-transparent cursor-pointer bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20 rounded-xl hover:shadow-lg hover:border-purple-300">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center justify-center w-12 h-12 bg-purple-100 rounded-lg dark:bg-purple-900/30">
                                        <i class="text-xl text-purple-600 fas fa-file-alt dark:text-purple-400"></i>
                                    </div>
                                    <span class="px-2 py-1 bg-{{ $member->documents_complete ? 'success' : 'amber' }}-100 text-{{ $member->documents_complete ? 'success' : 'amber' }}-700 dark:bg-{{ $member->documents_complete ? 'success' : 'amber' }}-900/30 dark:text-{{ $member->documents_complete ? 'success' : 'amber' }}-400 text-xs rounded-full">
                                        <i class="fas fa-{{ $member->documents_complete ? 'check' : 'exclamation' }} mr-1"></i>{{ $member->documents_complete ? 'Lengkap' : 'Perlu Update' }}
                                    </span>
                                </div>
                                <h4 class="mb-2 font-semibold text-gray-900 dark:text-white">Dokumen</h4>
                                <p class="mb-3 text-sm text-gray-600 dark:text-gray-400">Foto, KTP, sertifikat</p>
                                <button wire:click="$set('activeModal', 'document')" class="text-sm font-medium text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 group-hover:underline">
                                    <i class="mr-1 fas fa-edit"></i>Ubah Dokumen
                                </button>
                            </div>
                        </div>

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

            <!-- KTA Card Status -->
            @if($hasKtaCard && $ktaCard)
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

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-2 lg:grid-cols-4">
                <div class="p-6 transition-all bg-white shadow-lg dark:bg-gray-800 rounded-xl hover:shadow-xl animate-slide-up" style="animation-delay: 0.1s">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-gradient-to-br from-primary-500 to-primary-600">
                            <i class="text-xl text-white fas fa-calendar-check"></i>
                        </div>
                        <span class="text-xs text-gray-500 dark:text-gray-400">Berlaku hingga</span>
                    </div>
                    <p class="mb-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $member->expiry_date }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $member->days_until_expiry }} hari lagi</p>
                    <div class="mt-4">
                        <div class="w-full h-2 bg-gray-200 rounded-full dark:bg-gray-700">
                            <div class="h-2 rounded-full bg-gradient-to-r from-primary-500 to-primary-600" style="width: {{ $member->membership_percentage }}%"></div>
                        </div>
                    </div>
                </div>

                <div class="p-6 transition-all bg-white shadow-lg dark:bg-gray-800 rounded-xl hover:shadow-xl animate-slide-up" style="animation-delay: 0.2s">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-gradient-to-br from-success-500 to-emerald-600">
                            <i class="text-xl text-white fas fa-users"></i>
                        </div>
                        <span class="text-xs text-gray-500 dark:text-gray-400">Komisariat</span>
                    </div>
                    <p class="mb-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $member->komisariat }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $member->kecamatan }}</p>
                    <div class="flex items-center mt-4 text-sm text-success-600 dark:text-success-400">
                        <i class="mr-1 fas fa-map-marker-alt"></i>
                        <span>Lihat Lokasi</span>
                    </div>
                </div>

                <div class="p-6 transition-all bg-white shadow-lg dark:bg-gray-800 rounded-xl hover:shadow-xl animate-slide-up" style="animation-delay: 0.3s">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-gradient-to-br from-purple-500 to-pink-600">
                            <i class="text-xl text-white fas fa-graduation-cap"></i>
                        </div>
                        <span class="text-xs text-gray-500 dark:text-gray-400">Jenjang</span>
                    </div>
                    <p class="mb-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $member->jenjang }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $member->mata_pelajaran }}</p>
                    <div class="flex items-center mt-4 text-sm text-purple-600 dark:text-purple-400">
                        <i class="mr-1 fas fa-certificate"></i>
                        <span>{{ $member->sertifikat ? 'Sertifikat Ada' : 'Sertifikat Tidak Ada' }}</span>
                    </div>
                </div>

                <div class="p-6 transition-all bg-white shadow-lg dark:bg-gray-800 rounded-xl hover:shadow-xl animate-slide-up" style="animation-delay: 0.4s">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-gradient-to-br from-amber-500 to-orange-600">
                            <i class="text-xl text-white fas fa-coins"></i>
                        </div>
                        <span class="text-xs text-gray-500 dark:text-gray-400">Poin</span>
                    </div>
                    <p class="mb-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $member->points }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">+{{ $member->points_this_month }} bulan ini</p>
                    <div class="flex items-center mt-4 text-sm text-amber-600 dark:text-amber-400">
                        <i class="mr-1 fas fa-gift"></i>
                        <span>Tukar Poin</span>
                    </div>
                </div>
            </div>


        </div>
    </main>

    <!-- Modal 1: Data Pribadi -->
    @if($activeModal === 'personal')
    <div class="fixed inset-0 z-50 w-full h-full overflow-y-auto bg-gray-600 bg-opacity-50">
        <div class="relative w-11/12 p-5 mx-auto bg-white border shadow-2xl top-20 md:w-3/4 lg:w-2/3 rounded-2xl dark:bg-gray-800 animate-scale-in">
            <div class="flex items-center justify-between p-6 mb-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center">
                    <div class="flex items-center justify-center w-10 h-10 mr-3 rounded-lg bg-primary-100 dark:bg-primary-900/30">
                        <i class="text-xl fas fa-user text-primary-600 dark:text-primary-400"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Data Pribadi</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Perbarui informasi identitas dan kontak Anda</p>
                    </div>
                </div>
                <button wire:click="$set('activeModal', null)" class="text-gray-400 transition-colors hover:text-gray-600 dark:hover:text-gray-300">
                    <i class="text-xl fas fa-times"></i>
                </button>
            </div>

            <form wire:submit="updatePersonalData" class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap</label>
                        <input type="text" wire:model="personalData.nama_lengkap" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        @error('personalData.nama_lengkap') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">NIK</label>
                        <input type="text" wire:model="personalData.nik" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        @error('personalData.nik') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">NPA</label>
                        <input type="text" value="{{ $member->npa }}" class="w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg dark:border-gray-600 dark:bg-gray-600 dark:text-white" readonly>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Gelar Depan</label>
                        <input type="text" wire:model="personalData.gelar_depan" placeholder="Contoh: Dr., Ir., etc." class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        @error('personalData.gelar_depan') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Gelar Belakang</label>
                        <input type="text" wire:model="personalData.gelar_belakang" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        @error('personalData.gelar_belakang') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Tempat Lahir</label>
                        <input type="text" wire:model="personalData.tempat_lahir" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        @error('personalData.tempat_lahir') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Lahir</label>
                        <input type="date" wire:model="personalData.tanggal_lahir" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        @error('personalData.tanggal_lahir') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Jenis Kelamin</label>
                        <select wire:model="personalData.jenis_kelamin" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                        @error('personalData.jenis_kelamin') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Agama</label>
                        <select wire:model="personalData.agama" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                            <option value="Konghucu">Konghucu</option>
                        </select>
                        @error('personalData.agama') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Golongan Darah</label>
                        <select wire:model="personalData.golongan_darah" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="AB">AB</option>
                            <option value="O">O</option>
                        </select>
                        @error('personalData.golongan_darah') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Nomor HP</label>
                        <input type="text" wire:model="personalData.nomor_hp" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        @error('personalData.nomor_hp') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                        <input type="email" wire:model="personalData.email" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        @error('personalData.email') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Alamat</label>
                        <textarea wire:model="personalData.alamat" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white"></textarea>
                        @error('personalData.alamat') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Provinsi</label>
                        <select wire:model="personalData.provinsi_id" wire:change="loadKabupaten" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            @foreach($provinces as $province)
                            <option value="{{ $province->id }}">{{ $province->name }}</option>
                            @endforeach
                        </select>
                        @error('personalData.provinsi_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Kabupaten/Kota</label>
                        <select wire:model="personalData.kabupaten_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            @foreach($kabupatens as $kabupaten)
                            <option value="{{ $kabupaten->id }}">{{ $kabupaten->name }}</option>
                            @endforeach
                        </select>
                        @error('personalData.kabupaten_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Kode Pos</label>
                        <input type="text" wire:model="personalData.kode_pos" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        @error('personalData.kode_pos') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex justify-end pt-6 space-x-3 border-t border-gray-200 dark:border-gray-700">
                    <button type="button" wire:click="$set('activeModal', null)" class="px-6 py-2 text-gray-700 transition-colors bg-white border border-gray-300 rounded-lg dark:border-gray-600 dark:text-gray-300 dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2 text-white transition-all rounded-lg shadow bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 hover:shadow-lg">
                        <i class="mr-2 fas fa-save"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Modal 2: Data Pekerjaan -->
    @if($activeModal === 'work')
    <div class="fixed inset-0 z-50 w-full h-full overflow-y-auto bg-gray-600 bg-opacity-50">
        <div class="relative w-11/12 p-5 mx-auto bg-white border shadow-2xl top-20 md:w-3/4 lg:w-2/3 rounded-2xl dark:bg-gray-800 animate-scale-in">
            <div class="flex items-center justify-between p-6 mb-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center">
                    <div class="flex items-center justify-center w-10 h-10 mr-3 rounded-lg bg-success-100 dark:bg-success-900/30">
                        <i class="text-xl fas fa-briefcase text-success-600 dark:text-success-400"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Data Pekerjaan</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Perbarui informasi pekerjaan dan pendidikan Anda</p>
                    </div>
                </div>
                <button wire:click="$set('activeModal', null)" class="text-gray-400 transition-colors hover:text-gray-600 dark:hover:text-gray-300">
                    <i class="text-xl fas fa-times"></i>
                </button>
            </div>

            <form wire:submit="updateWorkData" class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Nama Instansi</label>
                        <input type="text" wire:model="workData.nama_instansi" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        @error('workData.nama_instansi') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Status Pegawai</label>
                        <select wire:model="workData.status_pegawai" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <option value="PNS">PNS</option>
                            <option value="CPNS">CPNS</option>
                            <option value="Honorer">Honorer</option>
                            <option value="Kontrak">Kontrak</option>
                            <option value="Swasta">Swasta</option>
                        </select>
                        @error('workData.status_pegawai') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">NIP/NRK</label>
                        <input type="text" wire:model="workData.nip" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        @error('workData.nip') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Pangkat/Golongan</label>
                        <input type="text" wire:model="workData.pangkat" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        @error('workData.pangkat') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Jabatan</label>
                        <input type="text" wire:model="workData.jabatan" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        @error('workData.jabatan') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">TMT CPNS</label>
                        <input type="date" wire:model="workData.tmt_cpns" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        @error('workData.tmt_cpns') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Jenjang Mengajar</label>
                        <select wire:model="workData.jenjang_mengajar" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <option value="TK">TK</option>
                            <option value="SD">SD</option>
                            <option value="SMP">SMP</option>
                            <option value="SMA">SMA</option>
                            <option value="SMK">SMK</option>
                        </select>
                        @error('workData.jenjang_mengajar') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Mata Pelajaran</label>
                        <input type="text" wire:model="workData.mata_pelajaran" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        @error('workData.mata_pelajaran') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Sertifikat Pendidik</label>
                        <select wire:model="workData.sertifikat_pendidik" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <option value="Sudah">Sudah</option>
                            <option value="Belum">Belum</option>
                            <option value="Sedang Proses">Sedang Proses</option>
                        </select>
                        @error('workData.sertifikat_pendidik') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Nomor Sertifikat</label>
                        <input type="text" wire:model="workData.nomor_sertifikat" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        @error('workData.nomor_sertifikat') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-gray-900 dark:text-white">Pendidikan Terakhir</h4>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Tingkat Pendidikan</label>
                            <select wire:model="workData.tingkat_pendidikan" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                <option value="S1">S1</option>
                                <option value="S2">S2</option>
                                <option value="S3">S3</option>
                            </select>
                            @error('workData.tingkat_pendidikan') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Jurusan</label>
                            <input type="text" wire:model="workData.jurusan" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            @error('workData.jurusan') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Nama Perguruan Tinggi</label>
                            <input type="text" wire:model="workData.perguruan_tinggi" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            @error('workData.perguruan_tinggi') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Tahun Lulus</label>
                            <input type="text" wire:model="workData.tahun_lulus" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            @error('workData.tahun_lulus') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-gray-900 dark:text-white">Lokasi Tugas</h4>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Alamat Tempat Tugas</label>
                        <textarea wire:model="workData.alamat_tugas" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white"></textarea>
                        @error('workData.alamat_tugas') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Provinsi</label>
                            <select wire:model="workData.provinsi_id" wire:change="loadKabupatenTugas" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                @foreach($provinces as $province)
                                <option value="{{ $province->id }}">{{ $province->name }}</option>
                                @endforeach
                            </select>
                            @error('workData.provinsi_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Kabupaten/Kota</label>
                            <select wire:model="workData.kabupaten_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                                @foreach($kabupatensTugas as $kabupaten)
                                <option value="{{ $kabupaten->id }}">{{ $kabupaten->name }}</option>
                                @endforeach
                            </select>
                            @error('workData.kabupaten_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Kode Pos</label>
                            <input type="text" wire:model="workData.kode_pos" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            @error('workData.kode_pos') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-6 space-x-3 border-t border-gray-200 dark:border-gray-700">
                    <button type="button" wire:click="$set('activeModal', null)" class="px-6 py-2 text-gray-700 transition-colors bg-white border border-gray-300 rounded-lg dark:border-gray-600 dark:text-gray-300 dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2 text-white transition-all rounded-lg shadow bg-gradient-to-r from-success-600 to-success-700 hover:from-success-700 hover:to-success-800 hover:shadow-lg">
                        <i class="mr-2 fas fa-save"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Modal 3: Dokumen -->
    @if($activeModal === 'document')
    <div class="fixed inset-0 z-50 w-full h-full overflow-y-auto bg-gray-600 bg-opacity-50">
        <div class="relative w-11/12 p-5 mx-auto bg-white border shadow-2xl top-20 md:w-4/5 lg:w-3/4 rounded-2xl dark:bg-gray-800 animate-scale-in">
            <div class="flex items-center justify-between p-6 mb-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center">
                    <div class="flex items-center justify-center w-10 h-10 mr-3 bg-purple-100 rounded-lg dark:bg-purple-900/30">
                        <i class="text-xl text-purple-600 fas fa-file-alt dark:text-purple-400"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Dokumen Keanggotaan</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Unggah dan kelola dokumen pendukung keanggotaan</p>
                    </div>
                </div>
                <button wire:click="$set('activeModal', null)" class="text-gray-400 transition-colors hover:text-gray-600 dark:hover:text-gray-300">
                    <i class="text-xl fas fa-times"></i>
                </button>
            </div>

            <form wire:submit="updateDocuments" class="p-6">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <!-- Foto -->
                    <div class="p-6 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                        <h4 class="flex items-center mb-4 font-semibold text-gray-900 dark:text-white">
                            <i class="mr-2 text-purple-600 fas fa-camera dark:text-purple-400"></i>
                            Foto Profil
                        </h4>
                        <div class="space-y-4">
                            <div class="flex justify-center">
                                @if($member->photo)
                                <img src="{{ $member->photo_url }}" alt="Current Photo" class="object-cover w-24 h-32 rounded-lg shadow-md">
                                @else
                                <div class="flex items-center justify-center w-24 h-32 bg-gray-200 rounded-lg dark:bg-gray-600">
                                    <i class="text-3xl text-gray-400 fas fa-user"></i>
                                </div>
                                @endif
                            </div>
                            <div class="text-center">
                                <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Format: JPG/PNG, Max: 2MB</p>
                                <label class="inline-flex items-center px-4 py-2 text-sm text-white transition-colors bg-purple-600 rounded-lg cursor-pointer hover:bg-purple-700">
                                    <i class="mr-2 fas fa-upload"></i>
                                    Ganti Foto
                                    <input type="file" wire:model="photo" accept="image/*" class="hidden">
                                </label>
                                @error('photo') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- KTP -->
                    <div class="p-6 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                        <h4 class="flex items-center mb-4 font-semibold text-gray-900 dark:text-white">
                            <i class="mr-2 text-purple-600 fas fa-id-card dark:text-purple-400"></i>
                            KTP/E-KTP
                        </h4>
                        <div class="space-y-4">
                            <div class="flex justify-center">
                                @if($member->ktp)
                                <img src="{{ $member->ktp_url }}" alt="KTP" class="object-cover w-24 h-32 rounded-lg shadow-md">
                                @else
                                <div class="flex items-center justify-center w-32 h-20 bg-gray-200 rounded-lg dark:bg-gray-600">
                                    <i class="text-3xl text-gray-400 fas fa-file-image"></i>
                                </div>
                                @endif
                            </div>
                            <div class="text-center">
                                <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Format: JPG/PNG/PDF, Max: 5MB</p>
                                <label class="inline-flex items-center px-4 py-2 text-sm text-white transition-colors bg-purple-600 rounded-lg cursor-pointer hover:bg-purple-700">
                                    <i class="mr-2 fas fa-upload"></i>
                                    Unggah KTP
                                    <input type="file" wire:model="ktp" accept="image/*,.pdf" class="hidden">
                                </label>
                                @error('ktp') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Ijazah -->
                    <div class="p-6 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                        <h4 class="flex items-center mb-4 font-semibold text-gray-900 dark:text-white">
                            <i class="mr-2 text-purple-600 fas fa-graduation-cap dark:text-purple-400"></i>
                            Ijazah Terakhir
                        </h4>
                        <div class="space-y-4">
                            <div class="flex justify-center">
                                @if($member->ijazah)
                                <div class="flex items-center justify-center w-32 h-20 bg-gray-200 rounded-lg dark:bg-gray-600">
                                    <i class="text-3xl text-gray-400 fas fa-file-pdf"></i>
                                </div>
                                @else
                                <div class="flex items-center justify-center w-32 h-20 bg-gray-200 rounded-lg dark:bg-gray-600">
                                    <i class="text-3xl text-gray-400 fas fa-file-pdf"></i>
                                </div>
                                @endif
                            </div>
                            <div class="text-center">
                                <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Format: PDF, Max: 5MB</p>
                                <label class="inline-flex items-center px-4 py-2 text-sm text-white transition-colors bg-purple-600 rounded-lg cursor-pointer hover:bg-purple-700">
                                    <i class="mr-2 fas fa-upload"></i>
                                    Unggah Ijazah
                                    <input type="file" wire:model="ijazah" accept=".pdf" class="hidden">
                                </label>
                                @error('ijazah') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Sertifikat Pendidik -->
                    <div class="p-6 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                        <h4 class="flex items-center mb-4 font-semibold text-gray-900 dark:text-white">
                            <i class="mr-2 text-purple-600 fas fa-certificate dark:text-purple-400"></i>
                            Sertifikat Pendidik
                        </h4>
                        <div class="space-y-4">
                            <div class="flex justify-center">
                                @if($member->sertifikat)
                                <div class="flex items-center justify-center w-32 h-20 bg-gray-200 rounded-lg dark:bg-gray-600">
                                    <i class="text-3xl text-gray-400 fas fa-file-pdf"></i>
                                </div>
                                @else
                                <div class="flex items-center justify-center w-32 h-20 bg-gray-200 rounded-lg dark:bg-gray-600">
                                    <i class="text-3xl text-gray-400 fas fa-file-pdf"></i>
                                </div>
                                @endif
                            </div>
                            <div class="text-center">
                                <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Format: PDF, Max: 5MB</p>
                                <label class="inline-flex items-center px-4 py-2 text-sm text-white transition-colors bg-purple-600 rounded-lg cursor-pointer hover:bg-purple-700">
                                    <i class="mr-2 fas fa-upload"></i>
                                    Unggah Sertifikat
                                    <input type="file" wire:model="sertifikat" accept=".pdf" class="hidden">
                                </label>
                                @error('sertifikat') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SK Pengangkatan -->
                    <div class="p-6 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                        <h4 class="flex items-center mb-4 font-semibold text-gray-900 dark:text-white">
                            <i class="mr-2 text-purple-600 fas fa-file-contract dark:text-purple-400"></i>
                            SK Pengangkatan
                        </h4>
                        <div class="space-y-4">
                            <div class="flex justify-center">
                                @if($member->sk_pengangkatan)
                                <div class="flex items-center justify-center w-32 h-20 bg-gray-200 rounded-lg dark:bg-gray-600">
                                    <i class="text-3xl text-gray-400 fas fa-file-pdf"></i>
                                </div>
                                @else
                                <div class="flex items-center justify-center w-32 h-20 bg-gray-200 rounded-lg dark:bg-gray-600">
                                    <i class="text-3xl text-gray-400 fas fa-file-pdf"></i>
                                </div>
                                @endif
                            </div>
                            <div class="text-center">
                                <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Format: PDF, Max: 5MB</p>
                                <label class="inline-flex items-center px-4 py-2 text-sm text-white transition-colors bg-purple-600 rounded-lg cursor-pointer hover:bg-purple-700">
                                    <i class="mr-2 fas fa-upload"></i>
                                    Unggah SK
                                    <input type="file" wire:model="sk_pengangkatan" accept=".pdf" class="hidden">
                                </label>
                                @error('sk_pengangkatan') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Dokumen Lain -->
                    <div class="p-6 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                        <h4 class="flex items-center mb-4 font-semibold text-gray-900 dark:text-white">
                            <i class="mr-2 text-purple-600 fas fa-folder-open dark:text-purple-400"></i>
                            Dokumen Lainnya
                        </h4>
                        <div class="space-y-4">
                            <div class="flex justify-center">
                                <div class="flex items-center justify-center w-32 h-20 bg-gray-200 rounded-lg dark:bg-gray-600">
                                    <i class="text-3xl text-gray-400 fas fa-plus"></i>
                                </div>
                            </div>
                            <div class="text-center">
                                <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Format: PDF/JPG/PNG, Max: 5MB</p>
                                <label class="inline-flex items-center px-4 py-2 text-sm text-white transition-colors bg-purple-600 rounded-lg cursor-pointer hover:bg-purple-700">
                                    <i class="mr-2 fas fa-upload"></i>
                                    Tambah Dokumen
                                    <input type="file" wire:model="document_lain" accept="image/*,.pdf" class="hidden">
                                </label>
                                @error('document_lain') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Document List -->
                <div class="mt-8">
                    <h4 class="mb-4 font-semibold text-gray-900 dark:text-white">Dokumen Terunggah</h4>
                    <div class="overflow-hidden bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                        <table class="w-full">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Nama Dokumen</th>
                                    <th class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Tanggal Unggah</th>
                                    <th class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Status</th>
                                    <th class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                                @foreach($member->documents as $document)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">{{ $document->name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ $document->created_at }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs rounded-full bg-{{ $document->status === 'Terverifikasi' ? 'success' : 'amber' }}-100 text-{{ $document->status === 'Terverifikasi' ? 'success' : 'amber' }}-700 dark:bg-{{ $document->status === 'Terverifikasi' ? 'success' : 'amber' }}-900/30 dark:text-{{ $document->status === 'Terverifikasi' ? 'success' : 'amber' }}-400">
                                            {{ $document->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ $document->url }}" target="_blank" class="text-sm text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300">
                                            <i class="mr-1 fas fa-eye"></i>Lihat
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="flex justify-end pt-6 space-x-3 border-t border-gray-200 dark:border-gray-700">
                    <button type="button" wire:click="$set('activeModal', null)" class="px-6 py-2 text-gray-700 transition-colors bg-white border border-gray-300 rounded-lg dark:border-gray-600 dark:text-gray-300 dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2 text-white transition-all rounded-lg shadow bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 hover:shadow-lg">
                        <i class="mr-2 fas fa-save"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Success Notification -->
    @if($showSuccessNotification)
    <div class="fixed z-50 top-4 right-4 animate-slide-up">
        <div class="flex items-center px-6 py-4 text-white rounded-lg shadow-lg bg-success-500">
            <i class="mr-3 text-xl fas fa-check-circle"></i>
            <div>
                <p class="font-semibold">{{ $successMessage }}</p>
                <p class="text-sm opacity-90">Data Anda sedang diverifikasi oleh admin</p>
            </div>
        </div>
    </div>
    @endif

    <!-- QR Code Modal -->
    @if($showQRCode)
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
</div>
