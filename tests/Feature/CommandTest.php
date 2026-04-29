<?php

use App\Models\Customer;
use Illuminate\Support\Str;

test('the create:customer runs successfully', function () {
    $name = fake()->name();
    $email = fake()->email();
    $password = Str::random(10);
    
    $this->artisan('customer:create', [
        '--name' => $name,
        '--email' => $email,
        '--password' => $password,
    ])->assertExitCode(0);

});

test('the create:customer creates a customer', function () {
    $name = fake()->name();
    $email = fake()->email();
    $password = Str::random(10);
    
    $this->artisan('customer:create', [
        '--name' => $name,
        '--email' => $email,
        '--password' => $password,
    ]);

    $customer = Customer::where('email', $email)
        ->where('name', $name)
        ->first();

    expect($customer)->not->toBeNull();
});
