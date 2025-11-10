<?php

namespace App\Livewire;

use Livewire\Component;

class Home extends Component
{
    public function layout(): string
    {
        return 'layouts.livewire';
    }

    public function render()
    {
        return view('livewire.home');
    }
}
