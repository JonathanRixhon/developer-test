<?php

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    Mail::fake();
});

test('The order route redirects after order for an authentified user', function () {
    $this->login();
    $this->clearOrders(auth()->user());

    $requestData = $this->productList()
        ->map(fn (Product $product) => ['product_id' => $product->id, 'qty' => rand(1, 4)])
        ->toArray();

    $response = $this->post(route('order.store'), ['items' => $requestData]);
    $response->assertStatus(302);
});

test('The order route redirects after order for an guest user', function () {
    $requestData = $this->productList()
        ->map(fn (Product $product) => ['product_id' => $product->id, 'qty' => rand(1, 4)])
        ->toArray();

    $response = $this->post(route('order.store'), [
        'email' => fake()->email(),
        'items' => $requestData,
    ]);

    $response->assertStatus(302);
});

test('The order route create an order for an authentified user', function () {
    $this->login();
    $this->clearOrders(auth()->user());

    $requestData = $this->productList()
        ->map(fn (Product $product) => ['product_id' => $product->id, 'qty' => rand(1, 4)])
        ->toArray();

    $this->post(route('order.store'), ['items' => $requestData]);

    expect(auth()->user()->orders()->first())
        ->not
        ->toBeNull();
});

test('The order route create an order for an guest user', function () {
    $email = fake()->email();
    $requestData = $this->productList()
        ->map(fn (Product $product) => ['product_id' => $product->id, 'qty' => rand(1, 4)])
        ->toArray();

    $this->post(route('order.store'), [
        'email' => $email,
        'items' => $requestData,
    ]);

    $order = Order::where('email', $email)->first();

    expect($order)
        ->not
        ->toBeNull();
});


test('The TotalDiscount is applied when the price >= 100€', function () {
    $email = fake()->email();

    $order = new Order([
        'email' => $email,
        'original_price' => 100,
        'total' => 100,
    ]);

    $order->applyDiscounts()->save();

    expect($order->total)->toBe($order->original_price * 0.9);
});

test('The TotalDiscount is applied when the price >= 100€', function () {
    $email = fake()->email();

    $order = new Order([
        'email' => $email,
        'original_price' => 100,
        'total' => 100,
    ]);

    $order->applyDiscounts()->save();

    expect($order->total)->toBe($order->original_price * 0.9);
});