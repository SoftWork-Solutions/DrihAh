<?php

namespace Database\Factories;

use App\Models\Cliente;
use App\Models\Comanda;
use App\Models\Servico;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comanda>
 */
class ComandaFactory extends Factory
{
    protected $model = Comanda::class;

    public function definition(): array
    {
        $valor = fake()->randomFloat(2, 30, 600);
        $sinal = max(0, $valor * fake()->randomFloat(2, 0.3, 0.7));

        return [
            'cliente_id' => Cliente::factory(),
            'servico_id' => Servico::factory(),
            'descricao' => fake('pt_BR')->optional()->sentence(),
            'preco_final' => round($valor, 2),
            'sinal' => round($sinal, 2),
            'tipo_pagamento' => fake()->randomElement(['Dinheiro', 'Pix', 'Débito', 'Crédito']),
            'status' => fake()->randomElement([ 1, 2, 3, 4]),
        ];
    }
}
