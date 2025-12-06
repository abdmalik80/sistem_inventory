<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        User::updateOrCreate([
            'email' => 'kasir@example.com',
        ], [
            'name' => 'Kasir',
            'password' => bcrypt('password'),
            'role' => 'kasir',
        ]);

        User::updateOrCreate([
            'email' => 'gudang@example.com',
        ], [
            'name' => 'Gudang',
            'password' => bcrypt('password'),
            'role' => 'gudang',
        ]);
    }
}
