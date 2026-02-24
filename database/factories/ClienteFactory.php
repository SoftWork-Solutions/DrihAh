<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cliente>
 */
class ClienteFactory extends Factory
{
    protected $model = Cliente::class;

    public function definition(): array
    {
        return [
            'nome' => fake('pt_BR')->name(),
            'telefone' => (string) fake('pt_BR')->numerify('###########'),
            'descricao' => fake('pt_BR')->optional()->sentence(),
        ];
    }
}
