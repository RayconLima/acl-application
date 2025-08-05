<?php

use App\Models\{User, Permission};

use function Pest\Laravel\getJson;

beforeEach(function () {
    $this->user   = User::factory()->create();
    $this->token  = $this->user->createToken('auth_token')->plainTextToken;
});

test('should return 403', function () {
    $this->getJson(route('users.index'), [
        'Authorization' => 'Bearer ' . $this->token
    ])->assertStatus(403);
});

test('should get resources users.index', function () {
    $permission   = Permission::factory()->create(['name' => 'users.index']);
    $this->user->permissions()->attach($permission);
    getJson(route('users.index'), [
        'Authorization' => 'Bearer '. $this->token
    ])->assertOk();
});

test('should get resources permissions.index', function () {
    $permission   = Permission::factory()->create(['name' => 'permissions.index']);
    $this->user->permissions()->attach($permission);
    getJson(route('permissions.index'), [
        'Authorization' => 'Bearer '. $this->token
    ])->assertOk();
});