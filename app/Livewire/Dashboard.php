<?php

namespace App\Livewire;

use App\Models\KtaCard;
use App\Models\MemberProfile;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Dashboard extends Component
{
    // User & Member Data
    public $user;

    public $member;

    public $isEditModalOpen = false;

    // Dashboard UI State
    public $activeModal = null;

    public $showSuccessNotification = false;

    public $successMessage = '';

    public $showQRCode = false;

    // Member Data Properties
    public $npa = '-';

    public $expiry_date = '-';

    public $days_until_expiry = 0;

    public $membership_percentage = 0;

    public $komisariat = '-';

    public $kecamatan = '-';

    public $jenjang = '-';

    public $mata_pelajaran = '-';

    public $sertifikat = false;

    public $points = 0;

    public $points_this_month = 0;

    public $qr_code_url = '';

    // Activity & Announcements
    public Collection $activities;

    public Collection $announcements;

    // Stats & Documents
    public $stats;

    public $ktaRequests = 0;

    public $activeCards = 0;

    public $pendingVerifications = 0;

    public $needsUpdate = 0;

    public $profileCompleteness = 0;

    public $documents = [];

    // KTA Card Data
    public $ktaCard = null;

    public $hasKtaCard = false;

    public function __construct()
    {
        $this->activities = collect();
        $this->announcements = collect();
    }

    public function mount(): void
    {
        // Load User & Member Data
        $this->user = Auth::user();
        $this->member = MemberProfile::with(['workData', 'documents'])
            ->where('user_id', Auth::id())
            ->first();

        if ($this->member) {
            // Set Member Properties
            $this->npa = $this->member->npa;
            $this->expiry_date = $this->member->expiry_date?->format('d M Y') ?? '-';

            // Calculate Days Until Expiry & Membership Percentage
            if ($this->member->expiry_date) {
                $now = now();
                $expiry = $this->member->expiry_date;
                $start = $this->member->created_at;

                $this->days_until_expiry = $now->diffInDays($expiry, false);
                $totalDays = $start->diffInDays($expiry);
                $remainingDays = $now->diffInDays($expiry);
                $this->membership_percentage = $totalDays > 0 ?
                    round(($remainingDays / $totalDays) * 100) : 0;
            }

            // Location & Work Info
            $this->komisariat = $this->member->komisariat ?? '-';
            $this->kecamatan = $this->member->kecamatan ?? '-';
            $this->jenjang = $this->member->workData?->jenjang ?? '-';
            $this->mata_pelajaran = $this->member->workData?->mata_pelajaran ?? '-';

            // Documents & Additional Info
            $this->sertifikat = $this->member->documents()
                ->where('document_type', 'sertifikat_pendidik')
                ->exists();

            // Points System
            $this->points = $this->member->points ?? 0;
            $this->points_this_month = $this->getPointsThisMonth();

            // QR Code
            $this->qr_code_url = $this->generateQRCodeUrl();
        }

        // Load Other Dashboard Data
        $this->calculateProfileCompleteness();
        $this->loadDocuments();
        $this->loadStats();
        $this->loadActivities();
        $this->loadAnnouncements();
        $this->loadKtaCard();
    }

    protected function loadActivities(): void
    {
        $this->activities = collect([
            [
                'icon' => 'fas fa-file-alt',
                'color' => 'primary',
                'title' => 'Pembaruan Profil',
                'description' => 'Data pribadi diperbarui',
                'time' => now()->subDays(2),
                'status' => 'completed',
                'status_color' => 'primary',
            ],
            [
                'icon' => 'fas fa-id-card',
                'color' => 'success',
                'title' => 'KTA Digital',
                'description' => 'KTA berhasil diunduh',
                'time' => now()->subDays(5),
                'status' => 'completed',
                'status_color' => 'success',
            ],
        ])->map(function ($activity) {
            return (object) $activity;
        });
    }

    protected function loadAnnouncements(): void
    {
        $this->announcements = collect([
            [
                'title' => 'Pembaruan KTA Digital',
                'description' => 'Sistem KTA digital telah diperbarui',
                'color' => 'primary',
                'icon' => 'fas fa-bell',
                'date' => now()->subDays(1),
            ],
            [
                'title' => 'Verifikasi Data',
                'description' => 'Mohon verifikasi data profil Anda',
                'color' => 'warning',
                'icon' => 'fas fa-exclamation-triangle',
                'date' => now()->subDays(3),
            ],
        ])->map(function ($announcement) {
            return (object) $announcement;
        });
    }

    protected function getPointsThisMonth(): int
    {
        return 10; // Replace with actual points calculation
    }

    public function openEditModal(): void
    {
        $this->isEditModalOpen = true;
    }

    public function closeEditModal(): void
    {
        $this->isEditModalOpen = false;
    }

    protected function generateQRCodeUrl(): string
    {
        return 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='.urlencode($this->npa);
    }

    protected function calculateProfileCompleteness(): void
    {
        if (! $this->member) {
            $this->profileCompleteness = 0;

            return;
        }

        $fields = [
            'npa',
            'name',
            'email',
            'phone',
            'address',
            'komisariat',
            'kecamatan',
        ];

        $filled = collect($fields)->filter(fn ($field) => ! empty($this->member->{$field})
        )->count();

        $this->profileCompleteness = round(($filled / count($fields)) * 100);
    }

    protected function loadDocuments(): void
    {
        if (! $this->member) {
            return;
        }

        $this->documents = $this->member->documents()
            ->latest()
            ->get()
            ->map(function ($doc) {
                return [
                    'name' => $doc->original_name,
                    'type' => $doc->type,
                    'size' => $doc->size,
                    'uploaded_at' => $doc->created_at->format('d M Y'),
                ];
            });
    }

    protected function loadStats(): void
    {
        if (! $this->member) {
            return;
        }

        $this->stats = [
            'days_active' => now()->diffInDays($this->member->created_at),
            'activities_count' => $this->activities->count(),
            'documents_count' => count($this->documents),
            'profile_completion' => $this->profileCompleteness,
        ];
    }

    protected function loadKtaCard(): void
    {
        if (! $this->user) {
            return;
        }

        $this->ktaCard = KtaCard::where('user_id', $this->user->id)
            ->where('status', 'active')
            ->first();

        $this->hasKtaCard = $this->ktaCard !== null;
    }

    #[Layout('components.layouts.dashboard')]
    public function render()
    {
        return view('livewire.dashboard');
    }
}
