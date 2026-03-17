<?php

use App\Models\TelegramLog;

it('saves telegram logs from the api', function () {
    $payload = [
        'username' => 'farm_user',
        'full_name' => 'Farm User',
        'message' => 'Need 5 bags of feed',
    ];

    $this->postJson('/api/telegram/log', $payload)
        ->assertOk()
        ->assertJson([
            'status' => 'saved',
        ]);

    $this->assertDatabaseHas('telegram_logs', $payload);
});

it('accepts nullable telegram log fields', function () {
    $this->postJson('/api/telegram/log', [
        'username' => null,
        'full_name' => null,
        'message' => null,
    ])
        ->assertOk()
        ->assertJson([
            'status' => 'saved',
        ]);

    expect(TelegramLog::count())->toBe(1);
});

it('validates telegram log string lengths', function () {
    $this->postJson('/api/telegram/log', [
        'username' => str_repeat('a', 256),
        'full_name' => str_repeat('b', 256),
        'message' => 'hello',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['username', 'full_name']);
});

