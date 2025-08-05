<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->count(10)->create();
        User::insert([
            [
                'id'        => Str::uuid(),
                'name'      => 'Raycon Lima',
                'email'     => 'raycon@gmail.com',
                'password'  => bcrypt('123456789')
            ],
            [
                'id'        => Str::uuid(),
                'name'      => 'Ranilce Lima',
                'email'     => 'ranilce@gmail.com',
                'password'  => bcrypt('123456789')
            ],
        ]);
    }
}
