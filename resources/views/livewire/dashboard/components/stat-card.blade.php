@props(['icon', 'label', 'value', 'subtitle', 'colorFrom', 'colorTo', 'delay' => '0', 'extra' => null])

<div class="p-6 transition-all bg-white shadow-lg dark:bg-gray-800 rounded-xl hover:shadow-xl animate-slide-up" style="animation-delay: {{ $delay }}s">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-gradient-to-br from-{{ $colorFrom }}-500 to-{{ $colorTo }}-600">
            <i class="text-xl text-white fas fa-{{ $icon }}"></i>
        </div>
        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $label }}</span>
    </div>
    <p class="mb-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $value }}</p>
    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $subtitle }}</p>
    @if($extra)
        {{ $extra }}
    @endif
</div>
