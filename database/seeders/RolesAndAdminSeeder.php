<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        foreach (array_keys(User::ROLES) as $role) {
            Role::findOrCreate($role, 'web');
        }

        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');
        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD not set in .env: no admin user created.');

            return;
        }

        $admin = User::updateOrCreate(['email' => $email], [
            'name' => env('ADMIN_NAME', 'ICONHOD Admin'),
            'password' => $password,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $admin->syncRoles(['super_admin']);
    }
}
