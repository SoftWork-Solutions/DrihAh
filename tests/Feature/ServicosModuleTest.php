<?php

namespace Tests\Feature;

use App\Models\Servico;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServicosModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_atendente_can_create_and_update_servico(): void
    {
        $this->seed(PermissionSeeder::class);

        $atendente = User::factory()->create();
        $atendente->syncRoles(['atendente']);

        $this->actingAs($atendente);

        $this->get(route('servicos.index'))->assertOk();
        $this->get(route('servicos.create'))->assertOk();

        $storeResponse = $this->post(route('servicos.store'), [
            'nome' => 'Polimento Completo',
            'preco' => 'R$ 1.234,56',
            'tempo_estimado' => 120,
            'descricao' => 'Servico criado em teste',
        ]);

        $storeResponse->assertRedirect('/servicos');

        $servico = Servico::where('nome', 'Polimento Completo')->first();
        $this->assertNotNull($servico);
        $this->assertSame('1234.56', number_format((float) $servico->preco, 2, '.', ''));

        $this->get(route('servicos.edit', $servico->id))->assertOk();

        $updateResponse = $this->post(route('servicos.update', $servico->id), [
            'nome' => 'Polimento Premium',
            'preco' => '2.000,00',
            'tempo_estimado' => 150,
            'descricao' => 'Servico atualizado em teste',
        ]);

        $updateResponse->assertRedirect('/servicos');

        $this->assertDatabaseHas('servicos', [
            'id' => $servico->id,
            'nome' => 'Polimento Premium',
        ]);
    }

    public function test_atendente_low_trust_cannot_access_create_servico(): void
    {
        $this->seed(PermissionSeeder::class);

        $lowTrust = User::factory()->create();
        $lowTrust->syncRoles(['atendente_low_trust']);

        $this->actingAs($lowTrust)
            ->get(route('servicos.create'))
            ->assertForbidden();
    }

    public function test_admin_can_delete_servico(): void
    {
        $this->seed(PermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->syncRoles(['admin']);

        $servico = Servico::factory()->create();

        $this->actingAs($admin)
            ->post(route('servicos.destroy', $servico->id))
            ->assertRedirect('/servicos');

        $this->assertSoftDeleted('servicos', ['id' => $servico->id]);
    }
}
