<?php

namespace Database\Factories;

use App\Models\CaixaPagamento;
use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CaixaPagamento>
 */
class CaixaPagamentoFactory extends Factory
{
    protected $model = CaixaPagamento::class;

    public function definition(): array
    {
        $total = round($this->faker->randomFloat(2, 50, 2000), 2);
        $desconto = $this->faker->optional(0.4)->numberBetween(0, 30);
        $troco = $this->faker->optional(0.3)->randomFloat(2, 0, 500);
        $dataCaixa = Carbon::instance($this->faker->dateTimeBetween('-1 year', '+1 year'));

        return [
            'cliente_id' => Cliente::factory(),
            'total' => $total,
            'desconto' => $desconto ?? 0,
            'tipo_pagamento' => $this->faker->randomElement(['dinheiro', 'credito', 'debito', 'pix', 'transferencia']),
            'troco' => $troco ?? 0,
            'created_at' => $dataCaixa->copy(),
            'updated_at' => $dataCaixa->copy(),
        ];
    }
}
