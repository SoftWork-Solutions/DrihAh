<?php

namespace Database\Factories;

use App\Models\Servico;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Servico>
 */
class ServicoFactory extends Factory
{
    protected $model = Servico::class;

    public function definition(): array
    {
        $valor = fake()->randomFloat(2, 20, 450);

        return [
            'nome' => fake('pt_BR')->words(2, true),
            'preco' => round($valor, 2),
            'tempo_estimado' => fake()->randomElement([30, 45, 60, 90, 120, 180]),
        ];
    }
}
