<?php

use App\Models\User;

use \App\Http\Middleware\ACLMiddleware;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

use function Pest\Laravel\{
    getJson, 
    postJson, 
    putJson, 
    deleteJson, 
    assertDatabaseHas, 
    assertDatabaseMissing, 
    withoutMiddleware
};

beforeEach(function () {
    withoutMiddleware([
        ACLMiddleware::class
    ]);

    $this->user   = User::factory()->create();
    $this->token  = $this->user->createToken('auth_token')->plainTextToken;
});

describe('status code 200', function () {
    test('should return 200', function () {
        getJson(route('users.index'), [
            'Authorization' => "Bearer {$this->token}"
        ])->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'email',
                    'permissions' => [],
                ]
            ],
        ])->assertOk();
    });

    test('should return 200 when receive many users', function () {
        User::factory()->count(20)->create();
        $response = getJson(route('users.index'), [
            'Authorization' => "Bearer {$this->token}"
        ])->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'email',
                    'permissions' => [],
                ]
            ],
            'meta' => [
                'total',
                'current_page',
                'from',
                'last_page',
                'links' => [],
                'path',
                'per_page',
                'to'
            ]
        ])->assertOk();

        expect(count($response['data']))->toBe(15);
        expect($response['meta']['total'])->toBe(21);
    });
});

describe('CRUD - Create, Read, Update and Delete', function () {
    it('Should be possible to create new user', function () {
        $data = [
            'name'      => 'John Snow',
            'email'     => 'john@example.com',
            'password'  => Hash::make('password'),
        ];
        $response = postJson(route('users.store'), $data, [
            'Authorization' => "Bearer {$this->token}"
        ])->assertCreated();

        assertDatabaseHas('users', [
            'id'    => $response['data']['id'],
            'name'  => 'John Snow',
            'email' => 'john@example.com',
        ]);
    });

    it('should return user', function () {
        getJson(route('users.show', $this->user->id), [
            'Authorization' => "Bearer {$this->token}"
        ])->assertOk()->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'email',
                'permissions' => []
            ]
        ]);
    });

    it('Should be possible to update user', function () {
        putJson(route('users.update', $this->user->id), ['name'  => 'John Snow'], [
            'Authorization' => "Bearer {$this->token}"
        ])->assertOk();

        assertDatabaseHas('users', [
            'id'    => $this->user->id,
            'name'  => 'John Snow',
        ]);
    });

    it('should delete user', function() {
        deleteJson(route('users.destroy', $this->user->id), [], [
            'Authorization' => "Bearer {$this->token}"
        ])->assertNoContent();
        assertDatabaseMissing('users', ['id' => $this->user->id]);
    });

    it('Should be return 404 when cannot update user', function () {
        putJson(route('users.update', 'user_id'), ['name'  => 'John Snow'], [
            'Authorization' => "Bearer {$this->token}"
        ])->assertNotFound();
    });
});

describe('validations', function () {
    it('should validate the data to create a new user', function () {
        postJson(route('users.store'), [], [
            'Authorization' => "Bearer {$this->token}"
        ])->assertStatus(422)->assertJsonValidationErrors([
            'name'      => trans('validation.required', ['attribute' => 'name']),
            'email'     => trans('validation.required', ['attribute' => 'email']),
            'password'  => trans('validation.required', ['attribute' => 'password'])
        ]);
    });
    it('should validate data to return 422 when updating a user', function () {
        putJson(route('users.update', ['user' => $this->user->id]), [], [
            'Authorization' => "Bearer {$this->token}"
        ])->assertStatus(422)->assertJsonValidationErrors([
            'name' => trans('validation.required', ['attribute' => 'name']),
        ]);
    });
    it('should validate the data to return 422 when updating a user whose password is at least 6 characters long', function () {
        $data = [
            'name'      => 'John Smith',
            'password'  => Str::random(5), // Senha com menos de 6 caracteres
        ];

        $response = putJson(route('users.update', ['user' => $this->user->id]), $data, [
            'Authorization' => "Bearer {$this->token}"
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'password' => trans(
                    'validation.min.string',
                    [
                        'attribute' => 'password',
                        'min'       => 6,
                    ]
                ),
            ]);
    });
    it('should validate data to return 422 when updating a user whose password is a maximum of 15 characters', function () {
        $data = [
            'name'      => 'John Smith',
            'password'  => Str::random(30), // Senha com menos de 6 caracteres
        ];

        $response = putJson(route('users.update', ['user' => $this->user->id]), $data, [
            'Authorization' => "Bearer {$this->token}"
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'password' => trans(
                    'validation.max.string',
                    [
                        'attribute' => 'password',
                        'max'       => 15,
                    ]
                ),
            ]);
    });
});

describe('Not found', function() {
    test('should return 404 when user not found', function () {
        getJson(route('users.show', 'user_id'), [
            'Authorization' => "Bearer {$this->token}"
        ])->assertNotFound();
    });
    it('should return 404 when no user can be found to delete', function() {
        deleteJson(route('users.destroy', 'user_id'), [], [
            'Authorization' => "Bearer {$this->token}"
        ])->assertNotFound();
    });
});

describe('pagination', function () {
    test('should return users page 2', function () {
        User::factory()->count(22)->create();
        $response = getJson(route('users.index') . '?page=2', [
            'Authorization' => "Bearer {$this->token}"
        ])->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'email',
                    'permissions' => [],
                ]
            ],
            'meta' => [
                'total',
                'current_page',
                'from',
                'last_page',
                'links' => [],
                'path',
                'per_page',
                'to'
            ]
        ])->assertOk();

        expect(count($response['data']))->toBe(8);
        expect($response['meta']['total'])->toBe(23);
    });
    test('should return the total number of users per page', function () {
        User::factory()->count(16)->create();
        $response = getJson(
            route('users.index') . '?total_per_page=4',
            [
                'Authorization' => 'Bearer ' . $this->token
            ]
        )->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'email', 'permissions' => []]
            ],
            'meta' => ['total', 'current_page', 'from', 'last_page', 'links' => [], 'path', 'per_page', 'to']
        ])->assertOk();

        expect(count($response['data']))->toBe(15);
        expect($response['meta']['total'])->toBe(17);
        expect($response['meta']['per_page'])->toBe(15);
    });
    test('should return the filtered user in a pagination', function () {
        User::factory()->count(20)->create();
        User::factory()->create(['name' => 'custom_name']);
        $response = getJson(
            route('users.index') . "?filter=custom_name",
            [
                'Authorization' => 'Bearer ' . $this->token
            ]
        )->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'email', 'permissions' => []]
            ],
            'meta' => ['total', 'current_page', 'from', 'last_page', 'links' => [], 'path', 'per_page', 'to']
        ])->assertOk();

        expect(count($response['data']))->toBe(1);
        expect($response['meta']['total'])->toBe(1);
        expect($response['meta']['per_page'])->toBe(15);
    });
});
