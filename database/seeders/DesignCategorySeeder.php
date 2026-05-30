<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DesignCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\DesignCategory::create([
            'name' => 'Start from Scratch',
            'slug' => 'start-from-scratch',
            'description' => 'Create a custom design from a blank t-shirt',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        \App\Models\DesignCategory::create([
            'name' => 'Templates',
            'slug' => 'templates',
            'description' => 'Choose from pre-made design templates',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        \App\Models\DesignCategory::create([
            'name' => 'Upload Design',
            'slug' => 'upload-design',
            'description' => 'Upload your own design file',
            'is_active' => true,
            'sort_order' => 3,
        ]);
    }
}
