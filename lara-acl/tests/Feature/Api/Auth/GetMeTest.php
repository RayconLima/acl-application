<?php

use App\Models\{User, Permission};

use function Pest\Laravel\getJson;

test('should not be possible to access my data', function () {
    getJson(route('auth.me'), [])->assertJson(['message' => 'Unauthenticated.'])->assertStatus(401);
});

test('should be possible to access my data', function () {
    $user = User::factory()->create();
    $token = $user->createToken('auth_token')->plainTextToken;
    getJson(route('auth.me'), [
        'Authorization' => "Bearer {$token}"
    ])
    ->assertJsonStructure([
        'data' => [
            'id',
            'name',
            'email',
            'permissions' => [],
        ],
    ])
    ->assertOk();
});
test('should be possible to access my data and our permissions', function () {
    Permission::factory()->count(3)->create();
    $user           = User::factory()->create();
    $permissionsIds = Permission::factory()->count(3)->create()->pluck('id')->toArray();
    $token          = $user->createToken('auth_token')->plainTextToken;
    $user->permissions()->attach($permissionsIds);

    getJson(route('auth.me'), [
        'Authorization' => "Bearer {$token}"
    ])
    ->assertJsonStructure([
        'data' => [
            'id',
            'name',
            'email',
            'permissions' => [
                '*' => [
                    'id',
                    'name',
                    'description',
                ]
            ],
        ],
    ])
    ->assertJsonCount(3, 'data.permissions')
    ->assertOk();
});