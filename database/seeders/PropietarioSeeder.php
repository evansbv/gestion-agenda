<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PropietarioSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Propietario',
            'email' => 'propietario@agenda.com',
            'password' => Hash::make('password'),
            'role' => 'propietario',
            'habilitado' => true,
            'email_verified_at' => now(),
        ]);
    }
}
