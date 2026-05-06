<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            'manage site settings',
            'manage users',
            'manage roles',
            'manage courses',
            'approve courses',
            'create courses',
            'edit courses',
            'delete courses',
            'enroll in courses',
            'view analytics',
            'grade assignments',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Roles and Assign Permissions
        
        // Admin: has everything
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->syncPermissions(Permission::all());

        // Instructor
        $instructorRole = Role::firstOrCreate(['name' => 'instructor']);
        $instructorRole->syncPermissions([
            'create courses',
            'edit courses',
            'manage courses',
            'grade assignments',
            'view analytics',
        ]);

        // Student
        $studentRole = Role::firstOrCreate(['name' => 'student']);
        $studentRole->syncPermissions([
            'enroll in courses',
        ]);

        // Assign roles to existing users based on their 'role' column
        User::all()->each(function ($user) {
            if ($user->role) {
                $user->assignRole($user->role);
            }
        });
    }
}
