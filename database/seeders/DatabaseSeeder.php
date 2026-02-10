<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user = User::factory()->create([
            'name' => 'mohammed bentalb',
            'email' => 'mohammedbentalb0@gmail.com',
        ]);
        $role = Role::create(["name" => 'ROLE_ADMIN']);
        $user->roles()->attach($role->id);

        $this->call([CategorySeeder::class, ProductSeeder::class, RoleSeeder::class]);
    }
}
