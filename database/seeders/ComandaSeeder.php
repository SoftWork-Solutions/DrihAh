<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Comanda;
use App\Models\Recebimento;
use App\Models\Servico;
use Illuminate\Database\Seeder;

class ComandaSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = Cliente::query()->get();
        $servicos = Servico::query()->get();

        if ($clientes->isEmpty()) {
            $clientes = Cliente::factory(30)->create();
        }

        if ($servicos->isEmpty()) {
            $servicos = Servico::factory(20)->create();
        }

        for ($indice = 0; $indice < 50; $indice++) {
            $cliente = $clientes->random();
            $quantidadeItens = random_int(1, min(4, $servicos->count()));
            $servicosSelecionados = $servicos->shuffle()->take($quantidadeItens)->values();

            $itens = [];
            $total = 0.0;

            foreach ($servicosSelecionados as $ordem => $servico) {
                $quantidade = random_int(1, 3);
                $valorUnitario = round((float) $servico->preco, 2);
                $subtotal = $valorUnitario * $quantidade;
                $total += $subtotal;

                $itens[] = [
                    'servico_id' => $servico->id,
                    'nome_servico' => $servico->nome,
                    'valor' => round($valorUnitario, 2),
                    'quantidade' => $quantidade,
                    'ordem' => $ordem + 1,
                ];
            }

            $sinal = max(0.0, $total * random_int(30, 70) / 100);
            $servicoPrincipal = $servicosSelecionados->first();

            $comanda = Comanda::query()->create([
                'cliente_id' => $cliente->id,
                'servico_id' => $servicoPrincipal->id,
                'descricao' => fake('pt_BR')->optional()->sentence(),
                'preco_final' => round($total, 2),
                'sinal' => round($sinal, 2),
                'tipo_pagamento' => fake()->randomElement(['Dinheiro', 'Pix', 'Débito', 'Crédito']),
                'status' => fake()->randomElement([ 1, 2, 3, 4]),
            ]);

            try{
                Recebimento::query()->create([
                    'descricao' => 'Pagamento referente a comanda #' . $comanda->id,
                    'valor' => round($sinal, 2),
                    'tipo_pagamento' => $comanda->tipo_pagamento,
                    'data_prevista_pagamento' => now()->toDateString(),
                    'observacoes' => 'Gerado automaticamente via seed de comandas.',
                ]);
            } catch (\Exception $e) {
                // Log the error or handle it as needed
            }

            $comanda->itens()->createMany($itens);
        }
    }

}
