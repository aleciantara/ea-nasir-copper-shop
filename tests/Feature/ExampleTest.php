<?php

use App\Models\User;
use Database\Seeders\RoleSeeder;

it('returns a spa shell on web routes', function () {
    $this->get('/')->assertOk();
});

it('exposes a health endpoint', function () {
    $this->getJson('/api/health')
        ->assertOk()
        ->assertJsonPath('status', 'ok');
});

it('registers a customer and returns a token', function () {
    $this->seed(RoleSeeder::class);

    $this->postJson('/api/auth/register', [
        'name' => 'Test Customer',
        'email' => 'customer.test@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])
        ->assertCreated()
        ->assertJsonStructure([
            'token',
            'user' => ['id', 'email'],
        ]);
});

it('allows managers to access manager-only api routes', function () {
    $this->seed(RoleSeeder::class);

    /** @var User $manager */
    $manager = User::factory()->create([
        'email' => 'manager.test@example.com',
    ]);
    $manager->assignRole('manager');

    $token = $manager->createToken('test')->plainTextToken;

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/admin/ping')
        ->assertOk()
        ->assertJsonPath('ok', true);
});

it('establishes a web session when logging in via the api', function () {
    $this->seed(RoleSeeder::class);

    /** @var User $manager */
    $manager = User::factory()->create([
        'email' => 'manager.test@example.com',
    ]);
    $manager->assignRole('manager');

    $this->postJson('/api/auth/login', [
        'email' => 'manager.test@example.com',
        'password' => 'password',
    ])->assertOk();

    $this->assertAuthenticatedAs($manager, 'web');
});

it('establishes a web session when calling me with a bearer token', function () {
    $this->seed(RoleSeeder::class);

    /** @var User $manager */
    $manager = User::factory()->create([
        'email' => 'manager.test@example.com',
    ]);
    $manager->assignRole('manager');

    $token = $manager->createToken('test')->plainTextToken;

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/auth/me')
        ->assertOk();

    $this->assertAuthenticatedAs($manager, 'web');
});
