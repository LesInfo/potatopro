<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\CultivarSeeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
   /* public function run(): void
    {
        // User::factory(10)->create();

        User::factory(8)->create([
           // 'name' => 'Test User',
           // 'email' => 'test@example.com',
            'date_of_birth'=>Carbon::now()->subYears(20)->format('Y-m-d')
        ]);
    }*/

    public function run()
{
    $this->call([
        UserSeeder::class,      // Primeiro cria os usuários
        CultivarSeeder::class,  // Depois as batatas/cultivares
        // Outras classes...
    ]);
}
}
