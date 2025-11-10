
<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Event Listeners for Child Component Events -->
            <div
                x-data
                @profile-updated.window="$dispatch('notify', {
                    type: 'success',
                    message: 'Data berhasil disimpan'
                })"
            >
                <!-- Status Alerts -->
                @if(session('success'))
                    <div class="mb-6 bg-success-100 dark:bg-success-900/30 border border-success-200 dark:border-success-800 p-4 rounded-xl flex items-center">
                        <i class="fas fa-check-circle text-success-500 dark:text-success-400 mr-3 text-xl"></i>
                        <p class="text-sm text-success-700 dark:text-success-300">{{ session('success') }}</p>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-6 bg-red-100 dark:bg-red-900/30 border border-red-200 dark:border-red-800 p-4 rounded-xl flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 dark:text-red-400 mr-3 text-xl"></i>
                        <p class="text-sm text-red-700 dark:text-red-300">{{ session('error') }}</p>
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-6 bg-red-100 dark:bg-red-900/30 border border-red-200 dark:border-red-800 p-4 rounded-xl">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-exclamation-triangle text-red-500 dark:text-red-400 mr-3 text-xl"></i>
                            <h3 class="text-sm font-semibold text-red-800 dark:text-red-200">Terdapat beberapa kesalahan:</h3>
                        </div>
                        <ul class="list-disc list-inside text-sm text-red-700 dark:text-red-300 space-y-1 ml-8">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Section Navigation -->
                <div class="mb-6">
                    <nav class="flex space-x-4" aria-label="Sections">
                        @foreach($sections as $key => $label)
                            <button
                                wire:click="changeSection('{{ $key }}')"
                                class="px-4 py-2 rounded-lg inline-flex items-center space-x-2 {{ $activeSection === $key
                                    ? 'bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 border border-primary-200 dark:border-primary-800'
                                    : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}"
                            >
                                @switch($key)
                                    @case('photo')
                                        <i class="fas fa-image"></i>
                                        @break
                                    @case('personal')
                                        <i class="fas fa-user"></i>
                                        @break
                                    @case('contact')
                                        <i class="fas fa-phone"></i>
                                        @break
                                    @case('work')
                                        <i class="fas fa-briefcase"></i>
                                        @break
                                    @case('address')
                                        <i class="fas fa-map-marker-alt"></i>
                                        @break
                                @endswitch
                                <span>{{ $label }}</span>
                            </button>
                        @endforeach
                    </nav>
                </div>

                <!-- Main Content Card -->
                <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden animate-fade-in">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-linear-to-r from-gray-50 to-gray-100 dark:from-gray-700/50 dark:to-gray-700">
                        <div class="flex items-center">
                            @switch($activeSection)
                                @case('photo')
                                    <i class="fas fa-image text-primary-500 dark:text-primary-400 text-xl mr-3"></i>
                                    @break
                                @case('personal')
                                    <i class="fas fa-user text-primary-500 dark:text-primary-400 text-xl mr-3"></i>
                                    @break
                                @case('contact')
                                    <i class="fas fa-phone text-primary-500 dark:text-primary-400 text-xl mr-3"></i>
                                    @break
                                @case('work')
                                    <i class="fas fa-briefcase text-primary-500 dark:text-primary-400 text-xl mr-3"></i>
                                    @break
                                @case('address')
                                    <i class="fas fa-map-marker-alt text-primary-500 dark:text-primary-400 text-xl mr-3"></i>
                                    @break
                            @endswitch
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $sections[$activeSection] }}</h2>
                        </div>
                    </div>

                    <div class="p-6">
                        <!-- Dynamic Component Loading -->
                        @switch($activeSection)
                            @case('photo')
                                <livewire:profile.profile-photo />
                                @break
                            @case('personal')
                                <livewire:profile.profile-personal />
                                @break
                            @case('contact')
                                <livewire:profile.profile-contact />
                                @break
                            @case('work')
                                <livewire:profile.profile-work />
                                @break
                            @case('address')
                                <livewire:profile.profile-address />
                                @break
                            @default
                                <livewire:profile.profile-personal />
                        @endswitch
                    </div>
                </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

@push('styles')
<style>
.animate-fade-in {
    animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endpush
                                </div>

                                <div>
                                    <label for="hp" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        No. HP <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-phone text-gray-400 dark:text-gray-600"></i>
                                        </div>
                                        <input type="text" id="hp" wire:model.defer="form.hp" required
                                            class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm
                                            dark:bg-gray-700 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div>
                            <label for="alamat" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Alamat <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute top-3 left-3 flex items-start pointer-events-none">
                                    <i class="fas fa-home text-gray-400 dark:text-gray-600"></i>
                                </div>
                                <textarea id="alamat" wire:model.defer="form.alamat" required rows="3"
                                    class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm
                                    dark:bg-gray-700 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"></textarea>
                            </div>
                        </div>

                        <div>
                            <label for="pos" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Kode Pos <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-mail-bulk text-gray-400 dark:text-gray-600"></i>
                                </div>
                                <input type="text" id="pos" wire:model.defer="form.pos" required maxlength="5"
                                    class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm
                                    dark:bg-gray-700 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                            </div>
                        </div>

                        <!-- Upload KTP -->
                                            <!-- Dynamic Component Loading -->
                    @switch($activeSection)
                        @case('photo')
                            <livewire:profile.profile-photo />
                            @break
                        @case('personal')
                            <livewire:profile.profile-personal />
                            @break
                        @case('contact')
                            <livewire:profile.profile-contact />
                            @break
                        @case('work')
                            <livewire:profile.profile-work />
                            @break
                        @case('address')
                            <livewire:profile.profile-address />
                            @break
                        @default
                            <livewire:profile.profile-personal />
                    @endswitch
                </div>
            </div>
        </div>
    </main>
</div>
@push('styles')
<style>
.animate-fade-in {
    animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endpush

                        <!-- Submit Button -->
                        <div class="flex justify-end space-x-3">
                            <button type="button"
                                class="px-6 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300
                                       bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-6 py-2 bg-linear-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800
                                       text-white rounded-lg shadow hover:shadow-lg transition-all">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-save"></i>
                                    <span>Simpan Perubahan</span>
                                </div>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>
