<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ProfileStatusRejected extends Component
{
    public $submission;

    public $rejectionReason = '';

    public function mount(): void
    {
        $user = Auth::user();
        $this->submission = $user->latestProfileSubmission;

        if ($this->submission && $this->submission->isRejected()) {
            $this->rejectionReason = $this->submission->notes ?? 'Data tidak lengkap atau tidak sesuai dengan persyaratan.';
        }
    }

    public function retryComplete(): void
    {
        $this->redirect(route('profile.complete'), navigate: true);
    }

    public function goToDashboard(): void
    {
        $this->redirect(route('dashboard'), navigate: true);
    }

    #[Layout('components.layouts.dashboard')]
    public function render()
    {
        return view('livewire.profile-status-rejected');
    }
}
