<?php

use App\Models\User;

test('guests are redirected to login for shop', function () {
    $response = $this->get(route('shop.index'));

    $response->assertRedirect(route('login'));
});

test('non client users cannot access shop', function () {
    $admin = User::factory()->create([
        'isAdmin' => true,
        'isFarmer' => false,
    ]);

    $response = $this->actingAs($admin)->get(route('shop.index'));

    $response->assertForbidden();
});

test('client users can access shop', function () {
    $client = User::factory()->create([
        'isAdmin' => false,
        'isFarmer' => false,
    ]);

    $response = $this->actingAs($client)->get(route('shop.index'));

    $response->assertOk();
});
