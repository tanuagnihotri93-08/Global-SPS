<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DevelopmentAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'tanu@gmail.com';
        $password = env('DEV_ADMIN_PASSWORD');

        if (! is_string($password) || $password === '') {
            throw new \RuntimeException('Set DEV_ADMIN_PASSWORD for this command before running DevelopmentAdminSeeder.');
        }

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
        $adminRole = Role::findOrCreate('admin', 'web');
        $adminRole->givePermissionTo($permissions);

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if (! $user) {
            $user = new User([
                'name' => 'Tanu Agnihotri',
                'email' => $email,
            ]);
        } else {
            $user->email = $email;
        }

        $user->password = Hash::make($password);
        $user->save();
        $user->syncRoles([$adminRole]);

        $this->command?->info('Development admin account is ready: '.$email);
    }
}
