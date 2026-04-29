<?php

test('the the login route redirects the authentified user', function () {
    $customer = $this->createCustomer();

    $response = $this->post(route('login'), [
        'email' => $customer->email,
        'password' => env('TEST_USER_PASSWORD'),
    ]);

    $response->assertStatus(302);
});

test('the the login route authentifies the user', function () {
    $customer = $this->createCustomer();
    
    $this->post(route('login'), [
        'email' => $customer->email,
        'password' => env('TEST_USER_PASSWORD'),
    ]);

    $this->assertAuthenticatedAs($customer);
});
