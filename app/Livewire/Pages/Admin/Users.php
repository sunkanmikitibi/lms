<?php

namespace App\Livewire\Pages\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.app', ['title' => 'Manage Users'])]
class Users extends Component
{
    use WithPagination;

    public $search = '';
    public $roleFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'roleFilter' => ['except' => ''],
    ];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedRoleFilter()
    {
        $this->resetPage();
    }

    public function updateUserRole($userId, $newRole)
    {
        $user = User::findOrFail($userId);
        
        // Prevent admins from demoting themselves (basic safety)
        if ($user->id === auth()->id() && $newRole !== 'admin') {
            session()->flash('error', 'You cannot change your own admin role.');
            return;
        }

        // Update legacy column
        $user->update(['role' => $newRole]);
        
        // Sync with Spatie Roles
        $user->syncRoles([$newRole]);

        session()->flash('success', "User role and permissions updated to {$newRole}.");
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->roleFilter, function ($query) {
                $query->where('role', $this->roleFilter);
            })
            ->latest()
            ->paginate(10);

        return view('pages.admin.users', [
            'users' => $users
        ]);
    }
}
