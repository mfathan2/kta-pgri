@props(['member', 'personalData', 'provinces', 'kabupatens', 'kecamatans', 'desas'])

<div class="fixed inset-0 z-50 w-full h-full overflow-y-auto bg-gray-600 bg-opacity-50" wire:click.self="$set('activeModal', null)">
    <div class="relative w-11/12 p-5 mx-auto bg-white border shadow-2xl top-20 md:w-3/4 lg:w-2/3 rounded-2xl dark:bg-gray-800">
        <div class="flex items-center justify-between p-6 mb-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center">
                <div class="flex items-center justify-center w-10 h-10 mr-3 bg-blue-100 rounded-lg dark:bg-blue-900/30">
                    <i class="text-xl text-blue-600 fas fa-user dark:text-blue-400"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Ubah Data Pribadi</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Perbarui informasi identitas dan kontak Anda</p>
                </div>
            </div>
            <button wire:click="$set('activeModal', null)" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <i class="text-xl fas fa-times"></i>
            </button>
        </div>

        <form wire:submit="updatePersonalData" class="p-6 space-y-6">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap *</label>
                    <input type="text" wire:model="personalData.nama_lengkap" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                    @error('personalData.nama_lengkap') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">NIK *</label>
                    <input type="text" wire:model="personalData.nik" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                    @error('personalData.nik') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Tempat Lahir *</label>
                    <input type="text" wire:model="personalData.tmp_lhr" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                    @error('personalData.tmp_lhr') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Lahir *</label>
                    <input type="date" wire:model="personalData.tgl_lhr" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                    @error('personalData.tgl_lhr') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Jenis Kelamin *</label>
                    <select wire:model="personalData.jenis_kelamin" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        <option value="">Pilih Jenis Kelamin</option>
                        @foreach(\App\Enums\JenisKelaminEnum::cases() as $jk)
                            <option value="{{ $jk->value }}">{{ $jk->value }}</option>
                        @endforeach
                    </select>
                    @error('personalData.jenis_kelamin') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Agama *</label>
                    <select wire:model="personalData.agama" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        <option value="">Pilih Agama</option>
                        @foreach(\App\Enums\AgamaEnum::cases() as $agama)
                            <option value="{{ $agama->value }}">{{ $agama->value }}</option>
                        @endforeach
                    </select>
                    @error('personalData.agama') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Golongan Darah</label>
                    <select wire:model="personalData.gol_darah" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                        <option value="">Pilih Golongan Darah</option>
                        @foreach(\App\Enums\GolDarahEnum::cases() as $gd)
                            <option value="{{ $gd->value }}">{{ $gd->value }}</option>
                        @endforeach
                    </select>
                    @error('personalData.gol_darah') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Nomor HP *</label>
                    <input type="text" wire:model="personalData.no_hp" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                    @error('personalData.no_hp') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Alamat Section -->
            <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                <h4 class="mb-4 text-sm font-semibold text-gray-900 dark:text-white">
                    <i class="mr-2 text-blue-600 fas fa-home"></i>Alamat Tempat Tinggal
                </h4>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Provinsi</label>
                        <select wire:model.live="personalData.residence_province_id" wire:change="loadKabupaten" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <option value="">Pilih Provinsi</option>
                            @foreach($provinces as $province)
                                <option value="{{ $province->id }}">{{ $province->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Kabupaten/Kota</label>
                        <select wire:model.live="personalData.residence_regency_id" wire:change="loadKecamatan" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <option value="">Pilih Kabupaten/Kota</option>
                            @foreach($kabupatens as $kabupaten)
                                <option value="{{ $kabupaten->id }}">{{ $kabupaten->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Kecamatan</label>
                        <select wire:model.live="personalData.residence_district_id" wire:change="loadDesa" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <option value="">Pilih Kecamatan</option>
                            @foreach($kecamatans as $kecamatan)
                                <option value="{{ $kecamatan->id }}">{{ $kecamatan->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Desa/Kelurahan</label>
                        <select wire:model="personalData.residence_village_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                            <option value="">Pilih Desa/Kelurahan</option>
                            @foreach($desas as $desa)
                                <option value="{{ $desa->id }}">{{ $desa->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Kode Pos</label>
                        <input type="text" wire:model="personalData.kode_pos" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Alamat Lengkap *</label>
                        <textarea wire:model="personalData.alamat" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:border-gray-600 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white" placeholder="Masukkan alamat lengkap sesuai KTP"></textarea>
                        @error('personalData.alamat') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-6 space-x-3 border-t border-gray-200 dark:border-gray-700">
                <button type="button" wire:click="$set('activeModal', null)" class="px-6 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg dark:border-gray-600 dark:text-gray-300 dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    Batal
                </button>
                <button type="submit" class="px-6 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    <i class="mr-2 fas fa-save"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
