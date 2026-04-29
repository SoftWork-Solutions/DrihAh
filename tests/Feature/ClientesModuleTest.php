<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientesModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_execute_clientes_crud_flow(): void
    {
        $this->seed(PermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->syncRoles(['admin']);

        $this->actingAs($admin);

        $this->get(route('clientes'))->assertOk();
        $this->get(route('clientes.create'))->assertOk();

        $storeResponse = $this->post(route('clientes.store'), [
            'nome' => 'Cliente Teste',
            'telefone' => '(11) 98888-7777',
            'descricao' => 'Cliente criado em teste',
        ]);

        $storeResponse->assertRedirect('/clientes');

        $cliente = Cliente::where('nome', 'Cliente Teste')->first();
        $this->assertNotNull($cliente);
        $this->assertSame('11988887777', $cliente->telefone);

        $this->get(route('clientes.edit', $cliente->id))->assertOk();

        $updateResponse = $this->post(route('clientes.update', $cliente->id), [
            'nome' => 'Cliente Atualizado',
            'telefone' => '11 97777-6666',
            'descricao' => 'Atualizado em teste',
        ]);

        $updateResponse->assertRedirect('/clientes');

        $this->assertDatabaseHas('clientes', [
            'id' => $cliente->id,
            'nome' => 'Cliente Atualizado',
            'telefone' => '11977776666',
        ]);

        $deleteResponse = $this->post(route('clientes.destroy', $cliente->id));
        $deleteResponse->assertRedirect('/clientes');

        $this->assertSoftDeleted('clientes', ['id' => $cliente->id]);
    }

    public function test_user_without_cliente_permissions_gets_403(): void
    {
        $this->seed(PermissionSeeder::class);

        $financeiro = User::factory()->create();
        $financeiro->syncRoles(['financeiro']);

        $this->actingAs($financeiro)
            ->get(route('clientes'))
            ->assertForbidden();
    }
}
