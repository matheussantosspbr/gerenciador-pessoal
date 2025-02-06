<?php

namespace Database\Seeders;

use App\Models\Admin\Auth\Admin;
use Illuminate\Support\Str;

class AdminSeeder
{
    /**
     * Seed the application's database.
     */
    public static function run(): void
    {
        Admin::create([
            'id_admin' => fake()->uuid(),
            'name' => fake()->name(),
            'email' => 'admin@admin.com',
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
