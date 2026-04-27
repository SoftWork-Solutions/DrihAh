<?php

namespace Tests\Feature;

use App\Models\Historico;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HistoricoJustificativaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_historicos_page(): void
    {
        $this->seed(PermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->syncRoles(['admin']);

        $response = $this->actingAs($admin)->get(route('admin.historicos.index'));

        $response->assertOk();
    }

    public function test_user_update_requires_justificativa(): void
    {
        $this->seed(PermissionSeeder::class);

        $superAdmin = User::factory()->create();
        $superAdmin->syncRoles(['super-admin']);

        $targetUser = User::factory()->create();

        $response = $this->actingAs($superAdmin)->post(route('admin.users.update', $targetUser->id), [
            'name' => 'Nome Atualizado',
            'email' => 'nome.atualizado@example.com',
            'roles' => [],
        ]);

        $response->assertSessionHasErrors(['justificativa']);
    }

    public function test_user_update_with_justificativa_persists_historico(): void
    {
        $this->seed(PermissionSeeder::class);

        $superAdmin = User::factory()->create([
            'name' => 'Super Usuario',
            'email' => 'super@example.com',
        ]);
        $superAdmin->syncRoles(['super-admin']);

        $targetUser = User::factory()->create([
            'name' => 'Usuario Alvo',
            'email' => 'alvo@example.com',
        ]);

        $response = $this->actingAs($superAdmin)->post(route('admin.users.update', $targetUser->id), [
            'name' => 'Usuario Alvo Atualizado',
            'email' => 'alvo.atualizado@example.com',
            'roles' => [],
            'justificativa' => 'Ajuste de dados cadastrais para manter consistencia.',
        ]);

        $response->assertRedirect(route('admin.users.index'));

        $historico = Historico::query()->where('nome_tabela', 'users')->where('tipo_acao', 'update')->latest('id')->first();

        $this->assertNotNull($historico);
        $this->assertSame('Ajuste de dados cadastrais para manter consistencia.', $historico->justificativa);
        $this->assertSame($superAdmin->id, $historico->user_id);
    }
}
