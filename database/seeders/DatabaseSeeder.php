<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Product::factory()->count(10)->create();

        Customer::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => 'password',
        ]);

        if (App::environment('testing')) {
            Customer::factory()->create([
                'name' => 'Testing User',
                'email' => env('TEST_USER_EMAIL'),
                'password' => env('TEST_USER_PASSWORD'),
            ]);
        }
    }
}
