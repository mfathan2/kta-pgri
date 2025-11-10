@props(['title', 'description', 'icon', 'complete', 'modalType', 'colorFrom', 'colorTo', 'iconColor'])

<div class="relative group">
    <div class="p-6 transition-all border-2 border-transparent cursor-pointer bg-gradient-to-br from-{{ $colorFrom }}-50 to-{{ $colorTo }}-50 dark:from-{{ $colorFrom }}-900/20 dark:to-{{ $colorTo }}-900/20 rounded-xl hover:shadow-lg hover:border-{{ $iconColor }}-300">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-{{ $iconColor }}-100 dark:bg-{{ $iconColor }}-900/30">
                <i class="text-xl fas fa-{{ $icon }} text-{{ $iconColor }}-600 dark:text-{{ $iconColor }}-400"></i>
            </div>
            <span class="px-2 py-1 bg-{{ $complete ? 'success' : 'amber' }}-100 text-{{ $complete ? 'success' : 'amber' }}-700 dark:bg-{{ $complete ? 'success' : 'amber' }}-900/30 dark:text-{{ $complete ? 'success' : 'amber' }}-400 text-xs rounded-full">
                <i class="fas fa-{{ $complete ? 'check' : 'exclamation' }} mr-1"></i>{{ $complete ? 'Lengkap' : 'Perlu Update' }}
            </span>
        </div>
        <h4 class="mb-2 font-semibold text-gray-900 dark:text-white">{{ $title }}</h4>
        <p class="mb-3 text-sm text-gray-600 dark:text-gray-400">{{ $description }}</p>
        <button wire:click="$set('activeModal', '{{ $modalType }}')" class="text-sm font-medium text-{{ $iconColor }}-600 dark:text-{{ $iconColor }}-400 hover:text-{{ $iconColor }}-700 dark:hover:text-{{ $iconColor }}-300 group-hover:underline">
            <i class="mr-1 fas fa-edit"></i>Ubah Data
        </button>
    </div>
</div>
