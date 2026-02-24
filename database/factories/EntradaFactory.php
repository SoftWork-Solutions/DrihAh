<?php

namespace Database\Factories;

use App\Models\Comanda;
use App\Models\Entrada;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Entrada>
 */
class EntradaFactory extends Factory
{
    protected $model = Entrada::class;

    public function definition(): array
    {
        return [
            'comanda_id' => Comanda::factory(),
            'valor' => round(fake()->randomFloat(2, 20, 1000), 2),
            'tipo_pagamento' => fake()->randomElement(['Dinheiro', 'Pix', 'Débito', 'Crédito']),
            'parcelas' => fake()->optional(0.3)->numberBetween(2, 12),
            'observacao' => fake('pt_BR')->optional()->sentence(),
        ];
    }
}
