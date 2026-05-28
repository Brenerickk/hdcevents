<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Criar administrador
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@gestorx.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Criar funcionários de exemplo
        User::create([
            'name' => 'João Silva',
            'email' => 'joao@gestorx.com',
            'password' => Hash::make('employee123'),
            'role' => 'employee',
        ]);

        User::create([
            'name' => 'Maria Santos',
            'email' => 'maria@gestorx.com',
            'password' => Hash::make('employee123'),
            'role' => 'employee',
        ]);

        User::create([
            'name' => 'Carlos Oliveira',
            'email' => 'carlos@gestorx.com',
            'password' => Hash::make('employee123'),
            'role' => 'employee',
        ]);
    }
}
