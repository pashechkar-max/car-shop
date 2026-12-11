<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Менеджер Иван',
            'email' => 'admin@shop.ru',
            'password' => Hash::make('password'),
            'role' => 'employee',
        ]);

        Car::create([
            'brand' => 'Toyota',
            'model' => 'RAV4',
            'engine_volume' => 2.0,
            'release_date' => '2022-05-15',
            'color' => 'Белый',
            'price' => 3200000,
            'description' => 'Полный привод, один владелец, отличное состояние.'
        ]);
    }
}

