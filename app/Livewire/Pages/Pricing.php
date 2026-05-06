<?php

namespace App\Livewire\Pages;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.guest')]
class Pricing extends Component
{
    public function render()
    {
        return view('pages.pricing', [
            'plans' => \App\Models\SubscriptionPlan::where('is_active', true)->orderBy('price')->get()
        ]);
    }
}
