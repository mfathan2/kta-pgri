<!-- Stats Cards -->
<div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-2 lg:grid-cols-4">
    <x-dashboard.stat-card
        icon="calendar-check"
        label="Berlaku hingga"
        :value="$member->expiry_date"
        :subtitle="$member->days_until_expiry . ' hari lagi'"
        colorFrom="primary"
        colorTo="primary"
        delay="0.1"
    >
        <x-slot:extra>
            <div class="mt-4">
                <div class="w-full h-2 bg-gray-200 rounded-full dark:bg-gray-700">
                    <div class="h-2 rounded-full bg-gradient-to-r from-primary-500 to-primary-600" style="width: {{ $member->membership_percentage }}%"></div>
                </div>
            </div>
        </x-slot:extra>
    </x-dashboard.stat-card>

    <x-dashboard.stat-card
        icon="users"
        label="Komisariat"
        :value="$member->komisariat"
        :subtitle="$member->kecamatan"
        colorFrom="success"
        colorTo="emerald"
        delay="0.2"
    >
        <x-slot:extra>
            <div class="flex items-center mt-4 text-sm text-success-600 dark:text-success-400">
                <i class="mr-1 fas fa-map-marker-alt"></i>
                <span>Lihat Lokasi</span>
            </div>
        </x-slot:extra>
    </x-dashboard.stat-card>

    <x-dashboard.stat-card
        icon="graduation-cap"
        label="Jenjang"
        :value="$member->jenjang"
        :subtitle="$member->mata_pelajaran"
        colorFrom="purple"
        colorTo="pink"
        delay="0.3"
    >
        <x-slot:extra>
            <div class="flex items-center mt-4 text-sm text-purple-600 dark:text-purple-400">
                <i class="mr-1 fas fa-certificate"></i>
                <span>{{ $member->sertifikat ? 'Sertifikat Ada' : 'Sertifikat Tidak Ada' }}</span>
            </div>
        </x-slot:extra>
    </x-dashboard.stat-card>

    <x-dashboard.stat-card
        icon="coins"
        label="Poin"
        :value="$member->points"
        :subtitle="'+' . $member->points_this_month . ' bulan ini'"
        colorFrom="amber"
        colorTo="orange"
        delay="0.4"
    >
        <x-slot:extra>
            <div class="flex items-center mt-4 text-sm text-amber-600 dark:text-amber-400">
                <i class="mr-1 fas fa-gift"></i>
                <span>Tukar Poin</span>
            </div>
        </x-slot:extra>
    </x-dashboard.stat-card>
</div>
