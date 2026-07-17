<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $adminRole = Role::firstWhere('slug', 'admin');

        if (! $adminRole) {
            return;
        }

        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@webdesa.local')],
            [
                'name' => 'Administrator',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'secret1234')),
                'role_id' => $adminRole->id,
            ]
        );
    }
}
