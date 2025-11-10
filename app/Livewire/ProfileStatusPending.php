<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ProfileStatusPending extends Component
{
    public $submission;

    public $submissionNumber;

    public $submittedDate;

    public $estimatedDate;

    public function mount(): void
    {
        $user = Auth::user();
        $this->submission = $user->latestProfileSubmission;

        if ($this->submission) {
            $this->submissionNumber = 'PGRI-'.date('Y-m-d').'-'.str_pad($this->submission->id, 4, '0', STR_PAD_LEFT);
            $this->submittedDate = $this->submission->submitted_at?->format('d F Y, H:i') ?? $this->submission->created_at->format('d F Y, H:i');
            $this->estimatedDate = $this->submission->created_at->addDays(5)->format('d F Y');
        }
    }

    #[Layout('components.layouts.dashboard')]
    public function render()
    {
        return view('livewire.profile-status-pending');
    }
}
