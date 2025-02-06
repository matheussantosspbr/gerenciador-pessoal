<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Str;

class UserSeeder
{
    /**
     * Seed the application's database.
     */
    public static function run(): void
    {
        User::create([
            'user_id' => fake()->uuid(),
            'name' => fake()->name(),
            'email' => 'user@user.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'remember_token' => Str::random(10),
            'profile_photo_path' => null,
            'current_team_id' => null,
        ]);
    }
}
