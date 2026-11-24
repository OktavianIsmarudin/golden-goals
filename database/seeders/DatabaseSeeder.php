<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::query()->updateOrCreate(['email' => env('GOLDEN_GOALS_ADMIN_EMAIL', 'admin@example.com')], [
            'name' => 'Golden Goals Super Admin',
            'password' => Hash::make(env('GOLDEN_GOALS_ADMIN_PASSWORD', 'change-this-password')),
            'role' => 'super_admin',
        ]);
    }
}
