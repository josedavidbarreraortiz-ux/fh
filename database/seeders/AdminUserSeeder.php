<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@fh.com'], // correo único
            [
                'name' => 'Administrador FH',
                'password' => Hash::make('12345678'),
            ]
        );

        // Asignar rol si aún no lo tiene
        if (!$admin->hasRole('Administrador')) {
            $admin->assignRole('Administrador');
        }
    }
}
