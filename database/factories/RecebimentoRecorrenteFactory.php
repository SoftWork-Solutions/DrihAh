<?php

namespace Database\Factories;

use App\Models\RecebimentoRecorrente;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RecebimentoRecorrente>
 */
class RecebimentoRecorrenteFactory extends Factory
{
    protected $model = RecebimentoRecorrente::class;

    public function definition(): array
    {
        $total = round($this->faker->randomFloat(2, 150, 8000), 2);
        $qtdParcelas = $this->faker->numberBetween(1, 24);
        $valorParcela = round($total / $qtdParcelas, 2);
        $dataInicio = Carbon::instance($this->faker->dateTimeBetween('-1 year', '+1 year'));
        $dataEncerramento = $this->faker->optional(0.3)->passthrough(
            $this->faker->dateTimeBetween($dataInicio->copy()->addMonth()->toDateTimeString(), $dataInicio->copy()->addYear()->toDateTimeString())
        );

        return [
            'descricao' => $this->faker->sentence(3),
            'total' => $total,
            'tipo_pagamento' => $this->faker->randomElement(['dinheiro', 'credito', 'debito', 'pix', 'transferencia', 'outro']),
            'qtd_parcelas' => $qtdParcelas,
            'valor_parcela' => $valorParcela,
            'data_encerramento_recorrencia' => $dataEncerramento,
            'created_at' => $dataInicio->copy(),
            'updated_at' => $dataInicio->copy(),
        ];
    }
}
