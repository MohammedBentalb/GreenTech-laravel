<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $tools = Category::create([
            'name' => 'tools',
            'parent_id' => null,
        ]);
     
        $plants = Category::create([
            'name' => 'plants',
            'parent_id' => null,
        ]);
     
        $seeds = Category::create([
            'name' => 'seeds',
            'parent_id' => null,
        ]);

        $wrench = Category::create([
            'name' => 'wrench',
            'parent_id' => $tools->id,
        ]);
     
        $rose = Category::create([
            'name' => 'rose',
            'parent_id' => $plants->id,
        ]);
     
        $chia = Category::create([
            'name' => 'chia',
            'parent_id' => $seeds->id,
        ]);
    }
}
