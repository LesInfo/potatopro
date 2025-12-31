<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Cria um usuário administrador específico
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@potato.com',
            'password' => bcrypt('123456'),
            'date_of_birth' => '1990-01-01'
        ]);

        // Cria outros 8 usuários aleatórios usando Factory
        User::factory(8)->create([
            'date_of_birth' => Carbon::now()->subYears(20)->format('Y-m-d')
        ]);
    }
}
