<?php

namespace App\Livewire\Pages\Admin;

use App\Models\SiteSetting;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app', ['title' => 'Platform Settings'])]
class Settings extends Component
{
    public $site_name;
    public $site_tagline;
    public $instructor_fee;

    public function mount()
    {
        $this->site_name = SiteSetting::get('site_name');
        $this->site_tagline = SiteSetting::get('site_tagline');
        $this->instructor_fee = SiteSetting::get('instructor_fee_percentage');
    }

    protected $rules = [
        'site_name' => 'required|string|max:255',
        'site_tagline' => 'required|string|max:255',
        'instructor_fee' => 'required|numeric|min:0|max:100',
    ];

    public function save()
    {
        $this->validate();

        SiteSetting::set('site_name', $this->site_name);
        SiteSetting::set('site_tagline', $this->site_tagline);
        SiteSetting::set('instructor_fee_percentage', $this->instructor_fee);

        session()->flash('success', 'Settings updated successfully!');
    }

    public function render()
    {
        return view('pages.admin.settings');
    }
}
