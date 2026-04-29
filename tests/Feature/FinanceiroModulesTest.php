<?php

namespace Tests\Feature;

use App\Models\Pagamento;
use App\Models\Recebimento;
use App\Models\RecebimentoRecorrente;
use App\Models\SaidaRecorrente;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinanceiroModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_financeiro_user_can_access_dashboard_and_reports(): void
    {
        $this->seed(PermissionSeeder::class);

        $financeiro = User::factory()->create();
        $financeiro->syncRoles(['financeiro']);

        $this->actingAs($financeiro)->get(route('financeiro.index'))->assertOk();
        $this->actingAs($financeiro)->get(route('financeiro.relatorios'))->assertOk();
        $this->actingAs($financeiro)->get(route('financeiro.relatorio_dia'))->assertOk();
        $this->actingAs($financeiro)->get(route('financeiro.relatorio_semana'))->assertOk();
        $this->actingAs($financeiro)->get(route('financeiro.relatorio_mes'))->assertOk();
        $this->actingAs($financeiro)->get(route('financeiro.relatorio_ano'))->assertOk();

        $this->actingAs($financeiro)
            ->post(route('financeiro.relatorio_periodo'), [
                'start_date' => now()->subDays(7)->toDateString(),
                'end_date' => now()->toDateString(),
            ])
            ->assertOk();
    }

    public function test_financeiro_user_can_create_entrada_e_saida_avulsas(): void
    {
        $this->seed(PermissionSeeder::class);

        $financeiro = User::factory()->create();
        $financeiro->syncRoles(['financeiro']);

        $this->actingAs($financeiro)->get(route('financeiro.saida_avulsa'))->assertOk();
        $this->actingAs($financeiro)->get(route('financeiro.entrada_avulsa'))->assertOk();

        $this->actingAs($financeiro)
            ->post(route('financeiro.saida_avulsa.store'), [
                'description' => 'Compra de material',
                'value' => 250.75,
                'date' => now()->toDateString(),
                'payment_method' => 'pix',
                'notes' => 'Registro de teste',
            ])
            ->assertRedirect(route('financeiro.saida_avulsa'));

        $this->actingAs($financeiro)
            ->post(route('financeiro.entrada_avulsa.store'), [
                'description' => 'Receita avulsa',
                'value' => 890.40,
                'date' => now()->toDateString(),
                'payment_method' => 'dinheiro',
                'notes' => 'Registro de teste',
            ])
            ->assertRedirect(route('financeiro.entrada_avulsa'));

        $this->assertDatabaseHas('saidas_unitarias', ['descricao' => 'Compra de material']);
        $this->assertDatabaseHas('recebimentos', ['descricao' => 'Receita avulsa']);
    }

    public function test_financeiro_user_can_manage_saidas_recorrentes(): void
    {
        $this->seed(PermissionSeeder::class);

        $financeiro = User::factory()->create();
        $financeiro->syncRoles(['financeiro']);

        $this->actingAs($financeiro)->get(route('financeiro.saidas_recorrentes.index'))->assertOk();
        $this->actingAs($financeiro)->get(route('financeiro.saidas_recorrentes.create'))->assertOk();

        $this->actingAs($financeiro)
            ->post(route('financeiro.saidas_recorrentes.store'), [
                'descricao' => 'Aluguel',
                'total' => 1200,
                'tipo_pagamento' => 'transferencia',
                'qtd_parcelas' => 12,
                'data_encerramento_recorrencia' => now()->addMonths(12)->toDateString(),
            ])
            ->assertRedirect(route('financeiro.saidas_recorrentes.index'));

        $saida = SaidaRecorrente::where('descricao', 'Aluguel')->first();
        $this->assertNotNull($saida);
        $this->assertDatabaseHas('saida_recorrente', ['id' => $saida->id, 'descricao' => 'Aluguel']);
    }

    public function test_financeiro_user_can_manage_recebimentos_recorrentes(): void
    {
        $this->seed(PermissionSeeder::class);

        $financeiro = User::factory()->create();
        $financeiro->syncRoles(['financeiro']);

        $this->actingAs($financeiro)->get(route('financeiro.recebimentos_recorrentes.index'))->assertOk();
        $this->actingAs($financeiro)->get(route('financeiro.recebimentos_recorrentes.create'))->assertOk();

        $this->actingAs($financeiro)
            ->post(route('financeiro.recebimentos_recorrentes.store'), [
                'descricao' => 'Contrato Mensal',
                'total' => 3000,
                'tipo_pagamento' => 'pix',
                'qtd_parcelas' => 6,
                'data_encerramento_recorrencia' => now()->addMonths(6)->toDateString(),
            ])
            ->assertRedirect(route('financeiro.recebimentos_recorrentes.index'));

        $recebimento = RecebimentoRecorrente::where('descricao', 'Contrato Mensal')->first();
        $this->assertNotNull($recebimento);
        $this->assertDatabaseHas('recebimentos_recorrentes', ['id' => $recebimento->id, 'descricao' => 'Contrato Mensal']);
    }

    public function test_user_without_permissions_is_redirected_from_financeiro_routes(): void
    {
        $this->seed(PermissionSeeder::class);

        $semPermissao = User::factory()->create();
        $semPermissao->syncRoles([]);

        $this->actingAs($semPermissao)
            ->get(route('financeiro.index'))
            ->assertRedirect(route('nao-autorizado'));
    }
}
