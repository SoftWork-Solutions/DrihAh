<?php

namespace Database\Seeders;

use App\Models\Servico;
use Illuminate\Database\Seeder;

class ServicoSeeder extends Seeder
{
    public function run(): void
    {
        $servicosBase = [
            ['nome' => 'Barra', 'preco' => 20.00, 'tempo_estimado' => 30],
            ['nome' => 'Ajuste De Cintura', 'preco' => 35.00, 'tempo_estimado' => 45],
            ['nome' => 'Troca De Zíper', 'preco' => 50.00, 'tempo_estimado' => 60],
            ['nome' => 'Ajuste De Manga', 'preco' => 40.00, 'tempo_estimado' => 45],
            ['nome' => 'Reforma De Vestido', 'preco' => 150.00, 'tempo_estimado' => 180],
            ['nome' => 'Conserto De Forro', 'preco' => 65.00, 'tempo_estimado' => 90],
        ];

        foreach ($servicosBase as $servico) {
            Servico::query()->firstOrCreate(
                ['nome' => $servico['nome']],
                [
                    'preco' => $servico['preco'],
                    'tempo_estimado' => $servico['tempo_estimado'],
                ]
            );
        }

        Servico::factory(20)->create();
    }
}
