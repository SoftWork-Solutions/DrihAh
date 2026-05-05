<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Comanda;
use App\Models\ComandaItem;
use App\Models\Historico;
use App\Models\Servico;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComandaHistoricoTest extends TestCase
{
    use RefreshDatabase;

    public function test_comanda_update_requires_justificativa(): void
    {
        $this->seed(PermissionSeeder::class);

        $user = User::factory()->create();
        $user->syncRoles(['super-admin']);

        $comanda = Comanda::factory()->create();
        $servico = Servico::factory()->create();

        $response = $this->actingAs($user)->post(route('comandas.update', $comanda->id), [
            'cliente_id' => $comanda->cliente_id,
            'servicos' => [
                [
                    'servico_id' => $servico->id,
                    'valor' => 120.00,
                    'quantidade' => 1,
                ],
            ],
            'descricao' => 'Atualizacao sem justificativa.',
            'preco_final' => 120.00,
            'sinal' => 60.00,
            'valor_parcela' => 60.00,
            'quantidade_parcelas' => 1,
            'tipo_pagamento' => 'Pix',
            'status' => 1,
        ]);

        $response->assertSessionHasErrors(['justificativa']);
    }

    public function test_comanda_update_with_justificativa_creates_historico(): void
    {
        $this->seed(PermissionSeeder::class);

        $user = User::factory()->create([
            'name' => 'Operador OS',
        ]);
        $user->syncRoles(['super-admin']);

        $cliente = Cliente::factory()->create();
        $servico = Servico::factory()->create([
            'nome' => 'Polimento',
            'preco' => 150,
        ]);

        $comanda = Comanda::factory()->create([
            'cliente_id' => $cliente->id,
            'servico_id' => $servico->id,
            'tipo_pagamento' => 'Pix',
            'status' => 1,
        ]);

        ComandaItem::factory()->create([
            'comanda_id' => $comanda->id,
            'servico_id' => $servico->id,
            'nome_servico' => $servico->nome,
            'valor' => 150,
            'quantidade' => 1,
            'ordem' => 1,
        ]);

        $response = $this->actingAs($user)->post(route('comandas.update', $comanda->id), [
            'cliente_id' => $cliente->id,
            'servicos' => [
                [
                    'servico_id' => $servico->id,
                    'valor' => 150,
                    'quantidade' => 2,
                ],
            ],
            'descricao' => 'Atualizacao de itens da OS.',
            'justificativa' => 'Cliente solicitou ajuste de quantidade no pedido.',
            'preco_final' => 300,
            'sinal' => 150,
            'valor_parcela' => 150,
            'quantidade_parcelas' => 1,
            'tipo_pagamento' => 'Pix',
            'status' => 2,
        ]);

        $response->assertRedirect('/comandas');

        $historico = Historico::query()
            ->where('nome_tabela', 'comandas')
            ->where('tipo_acao', 'update')
            ->latest('id')
            ->first();

        $this->assertNotNull($historico);
        $this->assertSame('Cliente solicitou ajuste de quantidade no pedido.', $historico->justificativa);
        $this->assertSame($user->id, $historico->user_id);
    }

    public function test_comanda_delete_requires_justificativa_and_logs_history(): void
    {
        $this->seed(PermissionSeeder::class);

        $user = User::factory()->create([
            'name' => 'Operador Exclusao',
        ]);
        $user->syncRoles(['super-admin']);

        $comanda = Comanda::factory()->create();

        $withoutJustificativa = $this->actingAs($user)->post(route('comandas.destroy', $comanda->id), []);
        $withoutJustificativa->assertSessionHasErrors(['justificativa']);

        $withJustificativa = $this->actingAs($user)->post(route('comandas.destroy', $comanda->id), [
            'justificativa' => 'OS cancelada por duplicidade de cadastro.',
        ]);

        $withJustificativa->assertRedirect('/comandas');

        $historico = Historico::query()
            ->where('nome_tabela', 'comandas')
            ->where('tipo_acao', 'delete')
            ->latest('id')
            ->first();

        $this->assertNotNull($historico);
        $this->assertSame('OS cancelada por duplicidade de cadastro.', $historico->justificativa);
    }
}
