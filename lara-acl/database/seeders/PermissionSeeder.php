<?php

namespace Database\Seeders;

use App\Models\{User, Permission};
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Permission::create([
        //     'id'            => Str::uuid(),
        //     'name'          => 'list_user',
        //     'description'   => 'teste',
        // ]);
        $permissionUserList = \App\Models\Permission::factory()->create(['name' => 'users.index']);
        $permissionUserStore = \App\Models\Permission::factory()->create(['name' => 'users.store']);
        $permissionUserUpdate = \App\Models\Permission::factory()->create(['name' => 'users.update']);
        $permissionUserDestroy = \App\Models\Permission::factory()->create(['name' => 'users.destroy']);

        $user = User::where('email', 'raycon@gmail.com')->first();
        $user->permissions()->attach([
            $permissionUserList->id,
            $permissionUserStore->id,
            $permissionUserUpdate->id,
            $permissionUserDestroy->id
        ]);
        $user->permissions()->get()->pluck('name');
    }
}
