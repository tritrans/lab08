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
        // User::factory(10)->create();

        // Create users with profiles
        User::factory()->count(5)->create()->each(function ($user) {
            $user->profile()->create([
                'address' => fake()->address(),
                'phone' => fake()->phoneNumber(),
            ]);
        });

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ])->profile()->create([
            'address' => '123 Test Street, Test City',
            'phone' => '0123456789',
        ]);

        // Create 5 categories, each with 10 products
        \App\Models\Category::factory()
            ->count(5)
            ->hasProducts(10)
            ->create();

        // Create students and courses with many-to-many relationship
        $this->call(StudentCourseSeeder::class);
    }
}
