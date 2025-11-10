<?php

namespace App\Livewire;

use App\Helpers\ImageHelper;
use App\Models\MemberProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

class Settings extends Component
{
    use WithFileUploads;

    public $user;

    public $member;

    // Photo upload
    public $newPhoto;

    public $currentPhoto;

    // Password change
    public $current_password;

    public $new_password;

    public $new_password_confirmation;

    // Notifications
    public $showSuccessNotification = false;

    public $successMessage = '';

    public $showErrorNotification = false;

    public $errorMessage = '';

    public function mount(): void
    {
        $this->user = Auth::user();
        $this->member = MemberProfile::where('user_id', Auth::id())->first();
        $this->currentPhoto = $this->member?->foto;
    }

    public function updatePhoto(): void
    {
        $this->validate([
            'newPhoto' => 'required|image|max:2048', // Max 2MB
        ]);

        if (! $this->member) {
            $this->showError('Profil anggota tidak ditemukan.');

            return;
        }

        // Delete old photo if exists
        if ($this->member->foto && Storage::disk('public')->exists($this->member->foto)) {
            Storage::disk('public')->delete($this->member->foto);
        }

        // Store new photo
        $path = $this->newPhoto->store('photos', 'public');

        // Update member profile
        $this->member->update(['foto' => $path]);

        // Update current photo display
        $this->currentPhoto = $path;

        // Reset input
        $this->reset('newPhoto');

        $this->showSuccess('Foto profil berhasil diperbarui!');
    }

    public function deletePhoto(): void
    {
        if (! $this->member || ! $this->member->foto) {
            $this->showError('Tidak ada foto untuk dihapus.');

            return;
        }

        // Delete photo file
        if (Storage::disk('public')->exists($this->member->foto)) {
            Storage::disk('public')->delete($this->member->foto);
        }

        // Update member profile
        $this->member->update(['foto' => null]);

        // Reset current photo
        $this->currentPhoto = null;

        $this->showSuccess('Foto profil berhasil dihapus!');
    }

    public function updatePassword(): void
    {
        $this->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Check if current password is correct
        if (! Hash::check($this->current_password, $this->user->password)) {
            $this->showError('Password saat ini tidak sesuai.');

            return;
        }

        // Update password
        $this->user->update([
            'password' => Hash::make($this->new_password),
        ]);

        // Reset form
        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);

        $this->showSuccess('Password berhasil diperbarui!');
    }

    protected function showSuccess(string $message): void
    {
        $this->successMessage = $message;
        $this->showSuccessNotification = true;
        $this->showErrorNotification = false;
    }

    protected function showError(string $message): void
    {
        $this->errorMessage = $message;
        $this->showErrorNotification = true;
        $this->showSuccessNotification = false;
    }

    #[Layout('components.layouts.dashboard')]
    public function render()
    {
        return view('livewire.settings');
    }
}
