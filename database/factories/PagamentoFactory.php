<?php

namespace Database\Factories;

use App\Models\Pagamento;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pagamento>
 */
class PagamentoFactory extends Factory
{
    protected $model = Pagamento::class;

    public function definition(): array
    {
        $dataPagamento = Carbon::instance($this->faker->dateTimeBetween('-1 year', '+1 year'));

        return [
            'descricao' => $this->faker->sentence(3),
            'valor' => $this->faker->randomFloat(2, 50, 3000),
            'data_prevista_pagamento' => $dataPagamento,
            'tipo_pagamento' => $this->faker->randomElement(['dinheiro', 'credito', 'debito', 'pix', 'transferencia', 'outro']),
            'observacoes' => $this->faker->optional(0.5)->sentence(),
            'created_at' => $dataPagamento->copy(),
            'updated_at' => $dataPagamento->copy(),
        ];
    }
}
