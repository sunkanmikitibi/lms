<?php

namespace App\Livewire\Pages;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app', ['title' => 'Messages'])]
class Messages extends Component
{
    public function render()
    {
        return view('pages.messages');
    }
}
