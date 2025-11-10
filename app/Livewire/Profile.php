<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

class Profile extends Component
{
    public string $activeSection = 'personal';

    protected array $sections = [
        'photo' => 'Foto Profil',
        'personal' => 'Data Pribadi',
        'contact' => 'Kontak',
        'work' => 'Data Pekerjaan',
        'address' => 'Alamat',
    ];

    public function mount(?string $section = null): void
    {
        $this->activeSection = $section ?? 'personal';
    }

    public function changeSection(string $section): void
    {
        if (array_key_exists($section, $this->sections)) {
            $this->activeSection = $section;
        }
    }

    public function getSections(): array
    {
        return $this->sections;
    }

    #[Layout('components.layouts.app')]
    public function render()
    {
        return view('livewire.profile', [
            'sections' => $this->sections,
        ]);
    }
}
