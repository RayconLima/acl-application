<?php

use App\Models\User;
use App\Http\Middleware\ACLMiddleware;
use App\Models\Permission;

use function Pest\Laravel\{
    getJson,
    postJson,
    withoutMiddleware,
    assertDatabaseCount,
};

beforeEach(function () {
    withoutMiddleware([
        ACLMiddleware::class
    ]);

    $this->user   = User::factory()->create();
    $this->token  = $this->user->createToken('auth_token')->plainTextToken;
});

test('should return all empty permissions of user', function () {
    getJson(route('users.permissions', $this->user->id), [
        'Authorization' => 'Bearer ' . $this->token
    ])->assertOk()->assertJsonStructure([
        'data' => [
            '*' => ['id', 'name', 'description']
        ]
    ]);
});

test('should return all permissions of user', function () {
    Permission::factory()->count(10)->create();
    $permissions = Permission::factory()->count(10)->create();
    $this->user->permissions()->sync($permissions->pluck('id')->toArray());
    getJson(route('users.permissions', $this->user->id), [
        'Authorization' => 'Bearer ' . $this->token
    ])->assertOk()->assertJsonStructure([
        'data' => [
            '*' => ['id', 'name', 'description']
        ]
    ])->assertJsonCount(10, 'data');
});

test('should sync permissions of user', function () {
    assertDatabaseCount('permissions', 0);
    $arrayPermissions = Permission::factory()->count(10)->create()->pluck('id')->toArray();
    postJson(route('users.permission.sync', $this->user->id), [
        'permissions' => $arrayPermissions
    ], [
        'Authorization' => 'Bearer ' . $this->token
    ])->assertOk();
    assertDatabaseCount('permissions', 10);
});

test('should validate permissions to sync user', function () {
    postJson(route('users.permission.sync', $this->user->id), [
        'permissions' => ['fake_permission_id']
    ], [
        'Authorization' => 'Bearer ' . $this->token
    ])->assertStatus(422);
});