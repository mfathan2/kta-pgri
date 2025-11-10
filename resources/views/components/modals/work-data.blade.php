@props(['workData', 'workDataForm', 'provinces', 'kabupatensTugas', 'kecamatansTugas', 'desasTugas'])

<div class="fixed inset-0 z-50 w-full h-full overflow-y-auto bg-gray-600 bg-opacity-50" wire:click.self="$set('activeModal', null)">
    <div class="relative w-11/12 p-5 mx-auto bg-white border shadow-2xl top-20 md:w-3/4 lg:w-2/3 rounded-2xl dark:bg-gray-800">
        <div class="flex items-center justify-between p-6 mb-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center">
                <div class="flex items-center justify-center w-10 h-10 mr-3 bg-green-100 rounded-lg dark:bg-green-900/30">
                    <i class="text-xl text-green-600 fas fa-briefcase dark:text-green-400"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Ubah Data Pekerjaan</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Perbarui informasi pekerjaan Anda</p>
                </div>
            </div>
            <button wire:click="$set('activeModal', null)" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <i class="text-xl fas fa-times"></i>
            </button>
        </div>

        <form wire:submit="updateWorkData" class="p-6 space-y-6">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Nama Instansi *</label>
                    <input type="text" wire:model="workDataForm.nama_instansi" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                    @error('workDataForm.nama_instansi') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">NIP</label>
                    <input type="text" wire:model="workDataForm.nip" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">NUPTK</label>
                    <input type="text" wire:model="workDataForm.nuptk" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Status Kepegawaian *</label>
                    <select wire:model="workDataForm.status_kepegawaian" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        <option value="">Pilih Status</option>
                        @foreach(\App\Enums\StatusPegawaiEnum::cases() as $status)
                            <option value="{{ $status->value }}">{{ $status->value }}</option>
                        @endforeach
                    </select>
                    @error('workDataForm.status_kepegawaian') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Pangkat/Golongan</label>
                    <select wire:model="workDataForm.pangkat_gol" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        <option value="">Pilih Pangkat/Golongan</option>
                        @foreach(\App\Enums\PangkatGolEnum::cases() as $pangkat)
                            <option value="{{ $pangkat->value }}">{{ $pangkat->value }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Jenjang Mengajar *</label>
                    <select wire:model="workDataForm.jenjang_mengajar" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        <option value="">Pilih Jenjang</option>
                        @foreach(\App\Enums\JenjangMengajarEnum::cases() as $jenjang)
                            <option value="{{ $jenjang->value }}">{{ $jenjang->value }}</option>
                        @endforeach
                    </select>
                    @error('workDataForm.jenjang_mengajar') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Mata Pelajaran</label>
                    <input type="text" wire:model="workDataForm.mata_pelajaran" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Sertifikat Pendidik</label>
                    <select wire:model="workDataForm.sertifikat_pendidik" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        <option value="">Pilih Status Sertifikat</option>
                        @foreach(\App\Enums\SertifikatPendidikEnum::cases() as $serdik)
                            <option value="{{ $serdik->value }}">{{ $serdik->value }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Pendidikan Terakhir</label>
                    <select wire:model="workDataForm.pendidikan" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        <option value="">Pilih Pendidikan</option>
                        @foreach(\App\Enums\PendidikanEnum::cases() as $pend)
                            <option value="{{ $pend->value }}">{{ $pend->value }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Lokasi Tugas Section -->
            <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                <h4 class="mb-4 text-sm font-semibold text-gray-900 dark:text-white">
                    <i class="mr-2 fas fa-map-marker-alt text-green-600"></i>Lokasi Tugas
                </h4>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Provinsi</label>
                        <select wire:model.live="workDataForm.work_province_id" wire:change="loadKabupatenTugas" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <option value="">Pilih Provinsi</option>
                            @foreach($provinces as $province)
                                <option value="{{ $province->id }}">{{ $province->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Kabupaten/Kota</label>
                        <select wire:model.live="workDataForm.work_regency_id" wire:change="loadKecamatanTugas" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <option value="">Pilih Kabupaten/Kota</option>
                            @foreach($kabupatensTugas as $kabupaten)
                                <option value="{{ $kabupaten->id }}">{{ $kabupaten->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Kecamatan</label>
                        <select wire:model.live="workDataForm.work_district_id" wire:change="loadDesaTugas" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <option value="">Pilih Kecamatan</option>
                            @foreach($kecamatansTugas as $kecamatan)
                                <option value="{{ $kecamatan->id }}">{{ $kecamatan->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Desa/Kelurahan</label>
                        <select wire:model="workDataForm.work_village_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <option value="">Pilih Desa/Kelurahan</option>
                            @foreach($desasTugas as $desa)
                                <option value="{{ $desa->id }}">{{ $desa->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Alamat Lengkap Tempat Tugas</label>
                        <textarea wire:model="workDataForm.alamat" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white"></textarea>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-6 space-x-3 border-t border-gray-200 dark:border-gray-700">
                <button type="button" wire:click="$set('activeModal', null)" class="px-6 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg dark:border-gray-600 dark:text-gray-300 dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    Batal
                </button>
                <button type="submit" class="px-6 py-2 text-white bg-green-600 rounded-lg hover:bg-green-700">
                    <i class="mr-2 fas fa-save"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
