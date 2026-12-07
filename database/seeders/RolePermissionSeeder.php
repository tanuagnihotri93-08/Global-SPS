<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissionNames = [
            'access admin dashboard',
            'access cms dashboard',
            'manage products',
            'manage categories',
            'manage news',
            'manage solutions',
            'manage accessories',
            'manage media',
            'manage inquiries',
            'manage users',
            'manage roles',
            'manage settings',
        ];

        $permissions = collect($permissionNames)
            ->map(fn (string $name): Permission => Permission::findOrCreate($name, 'web'));
        $editorPermissionNames = [
            'access cms dashboard',
            'manage products',
            'manage categories',
            'manage news',
            'manage solutions',
            'manage accessories',
            'manage media',
        ];

        $adminRole = Role::findOrCreate('admin', 'web');
        $editorRole = Role::findOrCreate('editor', 'web');
        $userRole = Role::findOrCreate('user', 'web');

        $adminRole->syncPermissions($permissions);
        $editorRole->syncPermissions($permissions->whereIn('name', $editorPermissionNames));
        $userRole->syncPermissions([]);

        User::whereDoesntHave('roles')->each(function (User $user) use ($userRole): void {
            $user->assignRole($userRole);
        });

        $adminEmail = env('ADMIN_EMAIL');

        if ($adminEmail && ($admin = User::where('email', $adminEmail)->first())) {
            $admin->syncRoles([$adminRole]);
        }

        $this->command?->info('Admin and user roles are ready.');
    }
}
