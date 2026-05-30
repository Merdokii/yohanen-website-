<?php

namespace Database\Seeders;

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
        $this->call(RoleSeeder::class);
        $this->call(DesignCategorySeeder::class);
        $this->call(ProductSeeder::class);

        $sampleUsers = [
            ['name' => 'Admin User', 'email' => 'admin@example.com', 'role' => 'admin'],
            ['name' => 'Owner User', 'email' => 'owner@example.com', 'role' => 'owner'],
            ['name' => 'Manager User', 'email' => 'manager@example.com', 'role' => 'manager'],
            ['name' => 'Clerk User', 'email' => 'clerk@example.com', 'role' => 'clerk'],
            ['name' => 'Customer User', 'email' => 'customer@example.com', 'role' => 'customer'],
            ['name' => 'Printing Company User', 'email' => 'printing-company@example.com', 'role' => 'printing_company'],
        ];

        foreach ($sampleUsers as $sample) {
            User::factory()->create([
                'name' => $sample['name'],
                'email' => $sample['email'],
                'password' => 'password',
            ])->assignRole($sample['role']);
        }
    }
}
