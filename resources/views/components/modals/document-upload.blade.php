@props(['member'])

<div class="fixed inset-0 z-50 w-full h-full overflow-y-auto bg-gray-600 bg-opacity-50" wire:click.self="$set('activeModal', null)">
    <div class="relative w-11/12 p-5 mx-auto bg-white border shadow-2xl top-20 md:w-3/4 rounded-2xl dark:bg-gray-800">
        <div class="flex items-center justify-between p-6 mb-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center">
                <div class="flex items-center justify-center w-10 h-10 mr-3 bg-purple-100 rounded-lg dark:bg-purple-900/30">
                    <i class="text-xl text-purple-600 fas fa-file-alt dark:text-purple-400"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Kelola Dokumen</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Unggah dokumen pendukung keanggotaan</p>
                </div>
            </div>
            <button wire:click="$set('activeModal', null)" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <i class="text-xl fas fa-times"></i>
            </button>
        </div>

        <form wire:submit="updateDocuments" class="p-6 space-y-6">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <!-- Foto -->
                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                    <h4 class="flex items-center mb-3 font-semibold text-gray-900 dark:text-white">
                        <i class="mr-2 text-purple-600 fas fa-camera dark:text-purple-400"></i>
                        Foto Profil <span class="text-red-500">*</span>
                    </h4>
                    @php
                        $fotoDoc = $member ? $member->documents->where('document_type', 'foto')->first() : null;
                    @endphp
                    @if($fotoDoc)
                    <img src="{{ Storage::url($fotoDoc->file_path) }}" alt="Foto" class="object-cover w-full h-32 mb-3 rounded-lg">
                    @endif
                    <input type="file" wire:model="foto" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                    @error('foto') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">JPG/PNG, Max: 2MB</p>
                </div>

                <!-- KTP -->
                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                    <h4 class="flex items-center mb-3 font-semibold text-gray-900 dark:text-white">
                        <i class="mr-2 text-purple-600 fas fa-id-card dark:text-purple-400"></i>
                        KTP/E-KTP <span class="text-red-500">*</span>
                    </h4>
                    @php
                        $ktpDoc = $member ? $member->documents->where('document_type', 'ktp')->first() : null;
                    @endphp
                    @if($ktpDoc)
                    <div class="p-2 mb-3 text-center bg-green-100 rounded-lg dark:bg-green-900/30">
                        <i class="text-2xl text-green-600 fas fa-file-alt dark:text-green-400"></i>
                        <p class="mt-1 text-xs text-green-700 dark:text-green-300">File terunggah</p>
                    </div>
                    @endif
                    <input type="file" wire:model="ktp_file" accept="image/*,application/pdf" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                    @error('ktp_file') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">JPG/PNG/PDF, Max: 5MB</p>
                </div>

                <!-- Ijazah -->
                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                    <h4 class="flex items-center mb-3 font-semibold text-gray-900 dark:text-white">
                        <i class="mr-2 text-purple-600 fas fa-graduation-cap dark:text-purple-400"></i>
                        Ijazah Terakhir (Opsional)
                    </h4>
                    @php
                        $ijazahDoc = $member ? $member->documents->where('document_type', 'ijazah')->first() : null;
                    @endphp
                    @if($ijazahDoc)
                    <div class="p-2 mb-3 text-center bg-green-100 rounded-lg dark:bg-green-900/30">
                        <i class="text-2xl text-green-600 fas fa-file-alt dark:text-green-400"></i>
                        <p class="mt-1 text-xs text-green-700 dark:text-green-300">File terunggah</p>
                    </div>
                    @endif
                    <input type="file" wire:model="ijazah_file" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                    @error('ijazah_file') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">PDF/JPG/PNG, Max: 5MB</p>
                </div>

                <!-- Sertifikat Pendidik -->
                <div class="p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl">
                    <h4 class="flex items-center mb-3 font-semibold text-gray-900 dark:text-white">
                        <i class="mr-2 text-purple-600 fas fa-certificate dark:text-purple-400"></i>
                        Sertifikat Pendidik (Opsional)
                    </h4>
                    @php
                        $sertifikatDoc = $member ? $member->documents->where('document_type', 'sertifikat_pendidik')->first() : null;
                    @endphp
                    @if($sertifikatDoc)
                    <div class="p-2 mb-3 text-center bg-green-100 rounded-lg dark:bg-green-900/30">
                        <i class="text-2xl text-green-600 fas fa-file-alt dark:text-green-400"></i>
                        <p class="mt-1 text-xs text-green-700 dark:text-green-300">File terunggah</p>
                    </div>
                    @endif
                    <input type="file" wire:model="sertifikat_pendidik_file" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                    @error('sertifikat_pendidik_file') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">PDF/JPG/PNG, Max: 5MB</p>
                </div>
            </div>

            <div class="flex justify-end pt-6 space-x-3 border-t border-gray-200 dark:border-gray-700">
                <button type="button" wire:click="$set('activeModal', null)" class="px-6 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg dark:border-gray-600 dark:text-gray-300 dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    Batal
                </button>
                <button type="submit" class="px-6 py-2 text-white bg-purple-600 rounded-lg hover:bg-purple-700">
                    <i class="mr-2 fas fa-save"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
