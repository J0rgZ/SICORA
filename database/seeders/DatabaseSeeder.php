<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'dni' => '71475177',
            'nombres' => 'Jorge Luis',
            'apellidos' => 'Briceño Diaz',
            'password' => Hash::make('71475177'),
            'rol' => 'admin',
        ]);
    }
}
