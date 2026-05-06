<?php

namespace App\Livewire\Pages\Admin;

use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Livewire\Attributes\Layout;

#[Layout('layouts.app', ['title' => 'Manage Permissions'])]
class Permissions extends Component
{
    public $permissions;
    public $newPermissionName = '';

    public function mount()
    {
        $this->refreshData();
    }

    public function refreshData()
    {
        $this->permissions = Permission::all();
    }

    public function createPermission()
    {
        $this->validate([
            'newPermissionName' => 'required|unique:permissions,name|max:255',
        ]);

        Permission::create(['name' => $this->newPermissionName]);
        $this->newPermissionName = '';
        $this->refreshData();
        session()->flash('success', 'Permission created successfully.');
    }

    public function deletePermission($permissionId)
    {
        $permission = Permission::findOrFail($permissionId);
        $permission->delete();
        $this->refreshData();
        session()->flash('success', 'Permission deleted successfully.');
    }

    public function render()
    {
        return view('pages.admin.permissions');
    }
}
