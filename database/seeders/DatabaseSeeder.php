<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            [
                'email' => 'admin@gmail.com',
            ],
            [
                'name' => 'Admin',
                'password' => Hash::make('12345678'),
                'role' => 'admin'
            ],


        );

        User::query()->updateOrCreate(
            [
                'email' => 'user@gmail.com',
            ],
            [
                'name' => 'User',
                'password' => Hash::make('12345678'),
                'role' => 'user'
            ]
        );

        $this->call([
            CategorySeeder::class,
            UnitSeeder::class,
            ProductSeeder::class,
        ]);

    }
}
