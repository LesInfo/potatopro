<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cultivar; // Verifique se o seu Model chama-se Cultivar

class CultivarSeeder extends Seeder
{
    public function run(): void
    {
        Cultivar::create([
            'nome' => 'Markies',
            'descricao' => 'Exportação 1',
            'codref' => 'MK-001',
            'status' => 0,
            'imagem' => 'markies.jpg'
        ]);

        Cultivar::create([
            'nome' => 'Ágata',
            'descricao' => 'Tipo Mesa 001',
            'codref' => 'AG-502',
            'status' => 1,
            'imagem' => 'agata.jpg'
        ]);
    }


}
