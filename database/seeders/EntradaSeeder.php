<?php

namespace Database\Seeders;

use App\Models\Comanda;
use App\Models\Entrada;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class EntradaSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('entradas')) {
            return;
        }

        $comandas = Comanda::query()->get();

        if ($comandas->isEmpty()) {
            return;
        }

        foreach ($comandas->random(min(30, $comandas->count())) as $comanda) {
            $qtdEntradas = random_int(1, 3);

            for ($indice = 0; $indice < $qtdEntradas; $indice++) {
                Entrada::factory()->create([
                    'comanda_id' => $comanda->id,
                ]);
            }
        }
    }
}
