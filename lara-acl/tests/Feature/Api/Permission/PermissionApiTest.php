<?php

use App\Http\Middleware\ACLMiddleware;
use App\Models\{User, Permission};
use Illuminate\Support\Str;
use function Pest\Laravel\{
    postJson,
    getJson,
    putJson,
    deleteJson,
    withoutMiddleware,
    assertDatabaseHas,
    assertDatabaseMissing
};

beforeEach(function () {
    withoutMiddleware([
        ACLMiddleware::class
    ]);

    $this->user         = User::factory()->create();
    $this->permission   = Permission::factory()->create();
    $this->token        = $this->user->createToken('auth_token')->plainTextToken;
});

describe('CRUD - Create, Read, Update and Delete', function () {
    it('Should be possible to create new permission', function () {
        $data = [
            'name'          => 'list_user',
            'description'   => 'list users',
        ];
        $response = postJson(route('permissions.store'), $data, [
            'Authorization' => "Bearer {$this->token}"
        ])->assertCreated();

        assertDatabaseHas('permissions', [
            'id'            => $response['data']['id'],
            'name'          => 'list_user',
            'description'   => 'list users',
        ]);
    });

    it('should return permission', function () {
        getJson(route('permissions.show', $this->permission->id), [
            'Authorization' => "Bearer {$this->token}"
        ])->assertOk()->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'description',
            ]
        ]);
    });

    it('Should be possible to update permission', function () {
        putJson(route('permissions.update', $this->permission->id), ['name'  => 'list_permission'], [
            'Authorization' => "Bearer {$this->token}"
        ])->assertOk();

        assertDatabaseHas('permissions', [
            'id'    => $this->permission->id,
            'name'  => 'list_permission',
        ]);
    });

    it('should delete permission', function () {
        deleteJson(route('permissions.destroy', $this->permission->id), [], [
            'Authorization' => "Bearer {$this->token}"
        ])->assertNoContent();
        assertDatabaseMissing('permissions', ['id' => $this->permission->id]);
    });

    it('Should be return 404 when cannot update permission', function () {
        putJson(route('permissions.update', 'permission_id'), ['name'  => 'list_permission'], [
            'Authorization' => "Bearer {$this->token}"
        ])->assertNotFound();
    });
});

describe('validations', function () {
    it('should validate data to return 200 when create a new permission - CREATE', function () {
        $data = [
            'name'          => 'Test Permission',
            'description'   => 'Test Description',
        ];

        $response = postJson(route('permissions.store'), $data, [
            'Authorization' => "Bearer {$this->token}",
        ]);

        $response->assertStatus(201);
    });

    it('should validate data to return 422 when create a new permission - CREATE', function () {
        $response = postJson(route('permissions.store'), ['description' => 'Test Description'], [
            'Authorization' => "Bearer {$this->token}",
        ]);

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'name' => trans('validation.required', ['attribute' => 'name']),
        ]);
    });

    it('should validate data to return 422 when updating a permission', function () {
        putJson(route('permissions.update', ['permission' => $this->permission->id]), [], [
            'Authorization' => "Bearer {$this->token}"
        ])->assertStatus(422)->assertJsonValidationErrors([
            'name' => trans('validation.required', ['attribute' => 'name']),
        ]);
    });
    it('should validate the data to return 422 when updating a permission whose name is at least 6 characters long', function () {
        $response = putJson(route('permissions.update', ['permission' => $this->permission->id]), [
            'name'  => Str::random(2)
        ], [
            'Authorization' => "Bearer {$this->token}"
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'name' => trans('validation.min.string', ['attribute' => 'name', 'min' => 3])
            ]);
    });
    it('should validate the data to return 422 when updating a permission whose name is a maximum of 15 characters', function () {
        $response = putJson(route('permissions.update', ['permission' => $this->permission->id]), [
            'name'  => str_repeat('a', 16)
        ], [
            'Authorization' => "Bearer {$this->token}"
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'name' => trans('validation.max.string', ['attribute' => 'name', 'max' => 15])
            ]);
    });
});

describe('Not found', function() {
    test('should return 404 when permission not found', function () {
        getJson(route('permissions.show', 'permission_id'), [
            'Authorization' => "Bearer {$this->token}"
        ])->assertNotFound();
    });
    it('should return 404 when no permission can be found to delete', function() {
        deleteJson(route('permissions.destroy', 'permission_id'), [], [
            'Authorization' => "Bearer {$this->token}"
        ])->assertNotFound();
    });
});

describe('pagination', function () {
    it('should return permissions page 2', function () {
        Permission::factory()->count(22)->create();
        $response = getJson(route('permissions.index') . '?page=2', [
            'Authorization' => "Bearer {$this->token}"
        ])->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'description',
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
    it('should return the total number of permissions per page', function () {
        Permission::factory()->count(16)->create();
        $response = getJson(
            route('permissions.index') . '?total_per_page=4',
            [
                'Authorization' => 'Bearer ' . $this->token
            ]
        )->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'description'],
            ],
            'meta' => ['total', 'current_page', 'from', 'last_page', 'links' => [], 'path', 'per_page', 'to']
        ])->assertOk();

        expect(count($response['data']))->toBe(15);
        expect($response['meta']['total'])->toBe(17);
        expect($response['meta']['per_page'])->toBe(15);
    });
    it('should return the filtered permission in a pagination', function () {
        Permission::factory()->count(20)->create();
        Permission::factory()->create(['name' => 'custom_name']);
        $response = getJson(
            route('permissions.index') . "?filter=custom_name",
            [
                'Authorization' => 'Bearer ' . $this->token
            ]
        )->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'description'],
            ],
            'meta' => ['total', 'current_page', 'from', 'last_page', 'links' => [], 'path', 'per_page', 'to']
        ])->assertOk();

        expect(count($response['data']))->toBe(1);
        expect($response['meta']['total'])->toBe(1);
        expect($response['meta']['per_page'])->toBe(15);
    });
});