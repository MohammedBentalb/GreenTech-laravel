<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder {
    public function run(): void {
        Role::firstOrCreate(['name' => "ROLE_ADMIN"]);
        Role::firstOrCreate(['name' => "ROLE_USER"]);
        Role::firstOrCreate(['name' => "ROLE_MANAGER"]);
    }
}
