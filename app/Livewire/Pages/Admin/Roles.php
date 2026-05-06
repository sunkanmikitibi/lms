<?php

namespace App\Livewire\Pages\Admin;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Livewire\Attributes\Layout;

#[Layout('layouts.app', ['title' => 'Manage Roles'])]
class Roles extends Component
{
    public $roles;
    public $permissions;
    public $newRoleName = '';
    public $editingRoleId = null;
    public $editingRoleName = '';
    public $selectedPermissions = [];

    public function mount()
    {
        $this->refreshData();
    }

    public function refreshData()
    {
        $this->roles = Role::with('permissions')->get();
        $this->permissions = Permission::all();
    }

    public function createRole()
    {
        $this->validate([
            'newRoleName' => 'required|unique:roles,name|max:255',
        ]);

        Role::create(['name' => $this->newRoleName]);
        $this->newRoleName = '';
        $this->refreshData();
        session()->flash('success', 'Role created successfully.');
    }

    public function editRole($roleId)
    {
        $role = Role::findOrFail($roleId);
        $this->editingRoleId = $roleId;
        $this->editingRoleName = $role->name;
        $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
    }

    public function updateRole()
    {
        $this->validate([
            'editingRoleName' => 'required|max:255|unique:roles,name,' . $this->editingRoleId,
        ]);

        $role = Role::findOrFail($this->editingRoleId);
        $role->name = $this->editingRoleName;
        $role->save();

        $role->syncPermissions($this->selectedPermissions);

        $this->cancelEdit();
        $this->refreshData();
        session()->flash('success', 'Role updated successfully.');
    }

    public function deleteRole($roleId)
    {
        $role = Role::findOrFail($roleId);
        
        if ($role->name === 'admin') {
            session()->flash('error', 'Cannot delete the admin role.');
            return;
        }

        $role->delete();
        $this->refreshData();
        session()->flash('success', 'Role deleted successfully.');
    }

    public function cancelEdit()
    {
        $this->editingRoleId = null;
        $this->editingRoleName = '';
        $this->selectedPermissions = [];
    }

    public function render()
    {
        return view('pages.admin.roles');
    }
}
