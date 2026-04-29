<?php

namespace Tests;

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    public $seed = true;

    protected function createCustomer(array $attributes = []): Customer
    {
        $baseAttributes = [
            'name' => fake()->name(),
            'email' => fake()->email(),
            'password' => env('TEST_USER_PASSWORD'),
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),  
        ];

        return Customer::create(array_merge($baseAttributes, $attributes));
    }

    protected function login(): bool
    {
        return Auth::attempt($this->loginCredentials());
    }

    protected function loginCredentials(): array
    {
        return [
            'email' => env('TEST_USER_EMAIL'),
            'password' => env('TEST_USER_PASSWORD'),
        ];
    }
    
    protected function clearOrders(Customer $customer): void
    {
        $customer->orders()->delete();
    }

    protected function productList(int $length = 4): Collection
    {
        return Product::inRandomOrder()
            ->select('id')
            ->limit(4)
            ->get();
    }
}
