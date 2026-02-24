<?php

namespace Database\Factories;

use App\Models\Comanda;
use App\Models\ComandaItem;
use App\Models\Servico;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ComandaItem>
 */
class ComandaItemFactory extends Factory
{
    protected $model = ComandaItem::class;

    public function definition(): array
    {
        $valor = fake()->randomFloat(2, 15, 300);

        return [
            'comanda_id' => Comanda::factory(),
            'servico_id' => Servico::factory(),
            'nome_servico' => fake('pt_BR')->words(2, true),
            'valor' => round($valor, 2),
            'quantidade' => fake()->numberBetween(1, 5),
            'ordem' => fake()->numberBetween(1, 5),
        ];
    }
}
