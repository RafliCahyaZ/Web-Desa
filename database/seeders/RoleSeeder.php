<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Administrator']);
        Role::firstOrCreate(['slug' => 'editor'], ['name' => 'Editor']);
        Role::firstOrCreate(['slug' => 'viewer'], ['name' => 'Viewer']);
    }
}
