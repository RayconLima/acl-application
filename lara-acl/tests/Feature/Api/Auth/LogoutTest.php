<?php

use App\Models\User;

use function Pest\Laravel\postJson;

it('Should logout case are authenticated', function () {
    $user = User::factory()->create();
    $token = $user->createToken('auth_token')->plainTextToken;
    postJson(route('auth.logout'), [], [
        'Authorization' => "Bearer {$token}"
    ])->assertStatus(204);
});

it("user unauthenticated shouldn't logout", function () {
    postJson(route('auth.logout'), [], [])->assertJson(['message' => 'Unauthenticated.'])->assertStatus(401);
});
