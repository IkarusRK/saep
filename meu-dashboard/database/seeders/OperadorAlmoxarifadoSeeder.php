<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OperadorAlmoxarifadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'operador@almoxarifado.com'],
            [
                'name' => 'Operador de Almoxarifado',
                'password' => Hash::make('password123'),
                'role' => 'operador_almoxarifado',
                'email_verified_at' => now(),
            ]
        );
    }
}
