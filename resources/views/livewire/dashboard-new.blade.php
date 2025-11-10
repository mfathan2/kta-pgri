<div class="flex-1">
    <div class="px-4 py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <!-- Welcome Section with KTA Info -->
        <div class="relative p-6 mb-8 overflow-hidden text-white shadow-xl bg-linear-to-r from-primary-500 to-primary-600 rounded-2xl">
            <div class="absolute top-0 right-0 w-64 h-64 -mt-32 -mr-32 bg-white rounded-full opacity-10"></div>
            <div class="relative z-10">
                <div class="flex flex-col items-center justify-between md:flex-row">
                    <div class="flex items-center space-x-4">
                        <!-- Foto Profil atau Inisial -->
                        @php
                            $fotoDoc = $member ? $member->documents->where('document_type', 'foto')->first() : null;
                            $initials = $member && $member->nama_lengkap
                                ? strtoupper(collect(explode(' ', $member->nama_lengkap))->take(2)->map(fn($word) => substr($word, 0, 1))->join(''))
                                : 'U';
                        @endphp
                        <div class="shrink-0">
                            @if($fotoDoc)
                                <img src="{{ Storage::url($fotoDoc->file_path) }}" alt="Foto Profil" class="object-cover w-16 h-16 border-4 border-white rounded-full shadow-lg">
                            @else
                                <div class="flex items-center justify-center w-16 h-16 text-2xl font-bold border-4 border-white rounded-full shadow-lg bg-white/20 backdrop-blur-sm">
                                    {{ $initials }}
                                </div>
                            @endif
                        </div>
                        <div>
                            <h2 class="mb-2 text-2xl font-bold">Selamat Datang, {{ $user->name }}!</h2>
                            <p class="mb-2 opacity-90">NPA: {{ $member->npa ?? '-' }}</p>
                            @if($ktaCard)
                            <div class="flex items-center space-x-4 text-sm">
                                <span class="flex items-center">
                                    <i class="mr-2 fas fa-id-card"></i>
                                    {{ $ktaCard->card_number }}
                                </span>
                                <span class="flex items-center">
                                    <i class="mr-2 fas fa-calendar"></i>
                                    Berlaku: {{ $ktaCard->expiry_date?->format('d M Y') }}
                                </span>
                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-white/20 backdrop-blur-sm">
                                    <i class="mr-1 fas fa-check-circle"></i>
                                    {{ $ktaCard->status }}
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="flex mt-4 space-x-3 md:mt-0">
                        @if($ktaCard)
                        <a href="{{ route('kta.download') }}" class="px-4 py-2 font-medium transition-all transform bg-white rounded-lg shadow-lg text-primary-600 hover:bg-gray-100 hover:scale-105">
                            <i class="mr-2 fas fa-download"></i>Unduh KTA Digital
                        </a>
                        <button wire:click="$toggle('showQRCode')" class="px-4 py-2 font-medium text-white transition-all rounded-lg bg-white/20 backdrop-blur-sm hover:bg-white/30">
                            <i class="mr-2 fas fa-qrcode"></i>QR Code
                        </button>
                        @else
                        <div class="px-4 py-2 rounded-lg bg-white/20 backdrop-blur-sm">
                            <i class="mr-2 fas fa-info-circle"></i>KTA belum tersedia
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Management Cards -->
        <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-3">
            <!-- Data Pribadi Card -->
            <div class="overflow-hidden transition-all bg-white shadow-lg dark:bg-gray-800 rounded-2xl hover:shadow-xl">
                <div class="p-6 text-white bg-linear-to-br from-blue-500 to-blue-600">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm">
                            <i class="text-2xl fas fa-user"></i>
                        </div>
                        @if($personalDataSubmission)
                            @if($personalDataSubmission->status === 'pending')
                                <span class="px-3 py-1 text-xs text-white rounded-full bg-amber-500 animate-pulse">
                                    <i class="mr-1 fas fa-clock"></i>
                                    Menunggu Verifikasi
                                </span>
                            @elseif($personalDataSubmission->status === 'rejected')
                                <button wire:click="showRejectionReason('{{ addslashes($personalDataSubmission->notes ?? 'Tidak ada alasan') }}')"
                                        class="px-3 py-1 text-xs text-white transition-all duration-200 bg-red-500 rounded-full hover:bg-red-600 hover:shadow-lg">
                                    <i class="mr-1 fas fa-exclamation-circle"></i>
                                    Perlu Perbaikan
                                    <i class="ml-1 fas fa-eye"></i>
                                </button>
                            @elseif($personalDataSubmission->status === 'approved')
                                <span class="px-3 py-1 text-xs text-white bg-green-500 rounded-full">
                                    <i class="mr-1 fas fa-check"></i>
                                    Telah Diperbarui
                                </span>
                            @endif
                        @else
                            <span class="px-3 py-1 text-xs text-white bg-green-500 rounded-full">
                                <i class="mr-1 fas fa-check"></i>
                                Terverifikasi
                            </span>
                        @endif
                    </div>
                    <h3 class="mb-2 text-xl font-bold">Data Pribadi</h3>
                    <p class="text-sm opacity-90">NIK, alamat, kontak</p>
                </div>
                <div class="p-6">
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">NIK:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $member->nik ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">No. HP:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $member->no_hp ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Email:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $member->email ?? '-' }}</span>
                        </div>
                    </div>
                    <button wire:click="$set('activeModal', 'personal')" class="w-full px-4 py-2 mt-6 text-white transition-all bg-blue-500 rounded-lg hover:bg-blue-600">
                        <i class="mr-2 fas fa-edit"></i>Ubah Data Pribadi
                    </button>
                </div>
            </div>

            <!-- Data Pekerjaan Card -->
            <div class="overflow-hidden transition-all bg-white shadow-lg dark:bg-gray-800 rounded-2xl hover:shadow-xl">
                <div class="p-6 text-white bg-linear-to-br from-green-500 to-green-600">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm">
                            <i class="text-2xl fas fa-briefcase"></i>
                        </div>
                        @if($workDataSubmission)
                            @if($workDataSubmission->status === 'pending')
                                <span class="px-3 py-1 text-xs text-white rounded-full bg-amber-500 animate-pulse">
                                    <i class="mr-1 fas fa-clock"></i>
                                    Menunggu Verifikasi
                                </span>
                            @elseif($workDataSubmission->status === 'rejected')
                                <button wire:click="showRejectionReason('{{ addslashes($workDataSubmission->notes ?? 'Tidak ada alasan') }}')"
                                        class="px-3 py-1 text-xs text-white transition-all duration-200 bg-red-500 rounded-full hover:bg-red-600 hover:shadow-lg">
                                    <i class="mr-1 fas fa-exclamation-circle"></i>
                                    Perlu Perbaikan
                                    <i class="ml-1 fas fa-eye"></i>
                                </button>
                            @elseif($workDataSubmission->status === 'approved')
                                <span class="px-3 py-1 text-xs text-white bg-green-500 rounded-full">
                                    <i class="mr-1 fas fa-check"></i>
                                    Telah Diperbarui
                                </span>
                            @endif
                        @else
                            <span class="px-3 py-1 text-xs text-white bg-green-500 rounded-full">
                                <i class="mr-1 fas fa-check"></i>
                                Terverifikasi
                            </span>
                        @endif
                    </div>
                    <h3 class="mb-2 text-xl font-bold">Data Pekerjaan</h3>
                    <p class="text-sm opacity-90">Instansi, jabatan, pendidikan</p>
                </div>
                <div class="p-6">
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Instansi:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $workData->nama_instansi ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Status:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $workData->status_pegawai ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Jenjang:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $workData->jenjang_mengajar ?? '-' }}</span>
                        </div>
                    </div>
                    <button wire:click="$set('activeModal', 'work')" class="w-full px-4 py-2 mt-6 text-white transition-all bg-green-500 rounded-lg hover:bg-green-600">
                        <i class="mr-2 fas fa-edit"></i>Ubah Data Pekerjaan
                    </button>
                </div>
            </div>

            <!-- Dokumen Card -->
            <div class="overflow-hidden transition-all bg-white shadow-lg dark:bg-gray-800 rounded-2xl hover:shadow-xl">
                <div class="p-6 text-white bg-linear-to-br from-purple-500 to-purple-600">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm">
                            <i class="text-2xl fas fa-file-alt"></i>
                        </div>
                        @if($documentsSubmission)
                            @if($documentsSubmission->status === 'pending')
                                <span class="px-3 py-1 text-xs text-white rounded-full bg-amber-500 animate-pulse">
                                    <i class="mr-1 fas fa-clock"></i>
                                    Menunggu Verifikasi
                                </span>
                            @elseif($documentsSubmission->status === 'rejected')
                                <button wire:click="showRejectionReason('{{ addslashes($documentsSubmission->notes ?? 'Tidak ada alasan') }}')"
                                        class="px-3 py-1 text-xs text-white transition-all duration-200 bg-red-500 rounded-full hover:bg-red-600 hover:shadow-lg">
                                    <i class="mr-1 fas fa-exclamation-circle"></i>
                                    Perlu Perbaikan
                                    <i class="ml-1 fas fa-eye"></i>
                                </button>
                            @elseif($documentsSubmission->status === 'approved')
                                <span class="px-3 py-1 text-xs text-white bg-green-500 rounded-full">
                                    <i class="mr-1 fas fa-check"></i>
                                    Telah Diperbarui
                                </span>
                            @endif
                        @else
                            <span class="px-3 py-1 text-xs text-white bg-green-500 rounded-full">
                                <i class="mr-1 fas fa-check"></i>
                                Terverifikasi
                            </span>
                        @endif
                    </div>
                    <h3 class="mb-2 text-xl font-bold">Dokumen</h3>
                    <p class="text-sm opacity-90">Foto, KTP, ijazah</p>
                </div>
                <div class="p-6">
                    <div class="space-y-3 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Foto:</span>
                            @if($member && $member->documents->where('document_type', 'foto')->first())
                            <span class="text-green-600 dark:text-green-400"><i class="fas fa-check-circle"></i> Ada</span>
                            @else
                            <span class="text-amber-600 dark:text-amber-400"><i class="fas fa-times-circle"></i> Belum</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 dark:text-gray-400">KTP:</span>
                            @if($member && $member->documents->where('document_type', 'ktp')->first())
                            <span class="text-green-600 dark:text-green-400"><i class="fas fa-check-circle"></i> Ada</span>
                            @else
                            <span class="text-amber-600 dark:text-amber-400"><i class="fas fa-times-circle"></i> Belum</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Ijazah:</span>
                            @if($member && $member->documents->where('document_type', 'ijazah')->first())
                            <span class="text-green-600 dark:text-green-400"><i class="fas fa-check-circle"></i> Ada</span>
                            @else
                            <span class="text-amber-600 dark:text-amber-400"><i class="fas fa-times-circle"></i> Belum</span>
                            @endif
                        </div>
                    </div>
                    <button wire:click="$set('activeModal', 'document')" class="w-full px-4 py-2 mt-6 text-white transition-all bg-purple-500 rounded-lg hover:bg-purple-600">
                        <i class="mr-2 fas fa-upload"></i>Kelola Dokumen
                    </button>
                </div>
            </div>
        </div>

        <!-- KTA Card Status (from kta_cards table) -->
        @if($ktaCard)
        <div class="p-6 mb-8 bg-white shadow-lg dark:bg-gray-800 rounded-2xl">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <div class="flex items-center justify-center w-12 h-12 mr-3 rounded-lg bg-amber-100 dark:bg-amber-900/30">
                        <i class="text-2xl fas fa-id-card text-amber-600 dark:text-amber-400"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Status Kartu KTA</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Informasi kartu keanggotaan Anda</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                    <p class="mb-1 text-sm text-gray-500 dark:text-gray-400">Nomor KTA</p>
                    <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $ktaCard->card_number }}</p>
                </div>
                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                    <p class="mb-1 text-sm text-gray-500 dark:text-gray-400">Tanggal Terbit</p>
                    <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $ktaCard->issue_date?->format('d M Y') }}</p>
                </div>
                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                    <p class="mb-1 text-sm text-gray-500 dark:text-gray-400">Tanggal Kadaluarsa</p>
                    <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $ktaCard->expiry_date?->format('d M Y') }}</p>
                </div>
                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                    <p class="mb-1 text-sm text-gray-500 dark:text-gray-400">Status Kartu</p>
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-{{ $ktaCard->status === 'active' ? 'green' : 'gray' }}-100 text-{{ $ktaCard->status === 'active' ? 'green' : 'gray' }}-700">
                        {{ ucfirst($ktaCard->status) }}
                    </span>
                </div>
            </div>
        </div>
        @endif

        <!-- Info Notice -->
        <div class="p-4 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-800 rounded-xl">
            <div class="flex items-start">
                <i class="mt-1 mr-3 text-blue-600 fas fa-info-circle dark:text-blue-400"></i>
                <div>
                    <p class="text-sm font-medium text-blue-900 dark:text-blue-300">Perubahan Data Memerlukan Verifikasi</p>
                    <p class="mt-1 text-xs text-blue-700 dark:text-blue-400">Setiap perubahan data yang Anda lakukan akan diverifikasi oleh admin dalam 1-3 hari kerja. Status perubahan dapat dilihat di halaman profil.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 1: Data Pribadi -->
    @if($activeModal === 'personal')
        <x-modals.personal-data :member="$member" :personalData="$personalData" :provinces="$provinces" :kabupatens="$kabupatens" :kecamatans="$kecamatans" :desas="$desas" />
    @endif

    <!-- Modal 2: Data Pekerjaan -->
    @if($activeModal === 'work')
        <x-modals.work-data :workData="$workData" :workDataForm="$workDataForm" :provinces="$provinces" :kabupatensTugas="$kabupatensTugas" :kecamatansTugas="$kecamatansTugas" :desasTugas="$desasTugas" />
    @endif

    <!-- Modal 3: Dokumen -->
    @if($activeModal === 'document')
        <x-modals.document-upload :member="$member" />
    @endif

    <!-- Success Notification -->
    @if($showSuccessNotification)
    <div class="fixed z-50 top-4 right-4 animate-slide-down">
        <div class="flex items-center px-6 py-4 text-white bg-green-500 rounded-lg shadow-lg">
            <i class="mr-3 text-xl fas fa-check-circle"></i>
            <div>
                <p class="font-semibold">{{ $successMessage }}</p>
                <p class="text-sm opacity-90">Data akan diverifikasi oleh admin</p>
            </div>
        </div>
    </div>
    @endif

    <!-- QR Code Modal -->
    @if($showQRCode && $ktaCard)
    <div class="fixed inset-0 z-50 w-full h-full overflow-y-auto bg-gray-600 bg-opacity-50" wire:click.self="$toggle('showQRCode')">
        <div class="relative p-5 mx-auto bg-white border shadow-2xl top-20 w-96 rounded-2xl dark:bg-gray-800">
            <div class="p-6 text-center">
                <h3 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">QR Code KTA</h3>
                <div class="inline-block p-4 mb-4 bg-white rounded-lg">
                    @if($ktaCard->qr_code)
                    <img src="{{ Storage::url($ktaCard->qr_code) }}" alt="QR Code" class="w-64 h-64">
                    @else
                    <div class="flex items-center justify-center w-64 h-64 bg-gray-100 rounded-lg dark:bg-gray-700">
                        <i class="text-6xl text-gray-400 fas fa-qrcode"></i>
                    </div>
                    @endif
                </div>
                <p class="mb-2 text-sm text-gray-600 dark:text-gray-400">{{ $user->name }}</p>
                <p class="mb-4 text-xs text-gray-500 dark:text-gray-400">{{ $ktaCard->card_number }}</p>
                <button wire:click="$toggle('showQRCode')" class="px-6 py-2 text-white rounded-lg bg-primary-600 hover:bg-primary-700">
                    Tutup
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- Rejection Reason Modal --}}
    @if($showRejectionModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
         x-data
         x-init="$el.focus()"
         @keydown.escape.window="$wire.closeRejectionModal()">
        <div class="relative w-full max-w-md overflow-hidden transition-all transform bg-white shadow-2xl dark:bg-gray-800 rounded-2xl"
             @click.away="$wire.closeRejectionModal()">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="flex items-center justify-center w-10 h-10 bg-red-100 rounded-full dark:bg-red-900/30">
                            <i class="text-lg text-red-600 fas fa-exclamation-circle dark:text-red-400"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Alasan Penolakan</h3>
                    </div>
                    <button wire:click="closeRejectionModal"
                            class="text-gray-400 transition-colors hover:text-gray-600 dark:hover:text-gray-300">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="p-4 mb-4 border-l-4 border-red-500 rounded-lg bg-red-50 dark:bg-red-900/20">
                    <p class="text-sm text-gray-700 whitespace-pre-wrap dark:text-gray-300">{{ $rejectionReason }}</p>
                </div>

                <div class="flex justify-end">
                    <button wire:click="closeRejectionModal"
                            class="px-6 py-2 text-white transition-all duration-200 rounded-lg bg-primary-600 hover:bg-primary-700 hover:shadow-lg">
                        <i class="mr-2 fas fa-check"></i>
                        Mengerti
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
