<?php

namespace Database\Seeders;

use App\Models\Subscriptions;
use App\Models\User;
use Illuminate\Support\Str;

class SubscriptionsSeeder
{
    /**
     * Seed the application's database.
     */
    public static function run(): void
    {

        Subscriptions::create([
            'subscription' => 'Assinatura Basica',
            'description' => 'Basic subscription',
            'price' => 0.00,
            'status' => true
        ]);
        
    }
}
