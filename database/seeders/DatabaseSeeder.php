<?php

namespace Database\Seeders;

use App\Models\Profile;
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
        $users = collect();

        $users[] = User::factory()
            ->has(Profile::factory())
            ->create([
                'name' => 'Tim MacDonald',
                'email' => 'tim@example.com',
            ]);

        $users[] = User::factory()
            ->has(Profile::factory())
            ->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
    }
}
