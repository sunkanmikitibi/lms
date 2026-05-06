<?php

namespace App\Livewire\Pages\Student;

use App\Models\Certificate;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app', ['title' => 'My Certificates'])]
class MyCertificates extends Component
{
    public function render()
    {
        $certificates = Certificate::where('user_id', Auth::id())
            ->with('course.instructor')
            ->orderBy('issued_at', 'desc')
            ->get();

        return view('pages.student.my-certificates', [
            'certificates' => $certificates,
        ]);
    }
}
