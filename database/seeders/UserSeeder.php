<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $mk = fn($name,$email,$role) => User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'role' => $role,
                'is_active' => true,
                'must_change_password' => true,
                'password' => Hash::make('123456'),
            ]
        );

        $mk('Admin ECO-ROTA', 'admin@ecorota.local', 'admin');
        $mk('Supervisor Municipal', 'supervisor@ecorota.local', 'supervisor');
        $mk('Registador de Pontos', 'registador@ecorota.local', 'registador');
        $mk('Motorista 01', 'motorista@ecorota.local', 'motorista');
    }
}
