<?php

namespace App\Livewire\Pages;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.guest')]
class Features extends Component
{
    public function render()
    {
        return view('pages.features');
    }
}
