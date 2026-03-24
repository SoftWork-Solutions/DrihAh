<?php

namespace Database\Factories;

use App\Models\Recebimento;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Recebimento>
 */
class RecebimentoFactory extends Factory
{
    protected $model = Recebimento::class;

    public function definition(): array
    {
        $dataRecebimento = Carbon::instance($this->faker->dateTimeBetween('-1 year', '+1 year'));

        return [
            'descricao' => $this->faker->sentence(3),
            'valor' => $this->faker->randomFloat(2, 100, 5000),
            'data_recebimento' => $dataRecebimento,
            'tipo_pagamento' => $this->faker->randomElement(['dinheiro', 'credito', 'debito', 'pix', 'transferencia', 'outro']),
            'observacoes' => $this->faker->optional(0.4)->sentence(),
            'created_at' => $dataRecebimento->copy(),
            'updated_at' => $dataRecebimento->copy(),
        ];
    }
}
