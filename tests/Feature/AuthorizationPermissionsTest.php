<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationPermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_permission_receives_403_on_servicos(): void
    {
        $this->seed(PermissionSeeder::class);

        $user = User::factory()->create();
        $user->syncRoles(['financeiro']);

        $response = $this->actingAs($user)->get('/servicos');

        $response->assertForbidden();
    }

    public function test_user_with_permission_can_access_servicos(): void
    {
        $this->seed(PermissionSeeder::class);

        $user = User::factory()->create();
        $user->syncRoles(['atendente']);

        $response = $this->actingAs($user)->get('/servicos');

        $response->assertOk();
    }

    public function test_low_trust_user_cannot_access_create_servico_form(): void
    {
        $this->seed(PermissionSeeder::class);

        $user = User::factory()->create();
        $user->syncRoles(['atendente_low_trust']);

        $response = $this->actingAs($user)->get('/servicos/create');

        $response->assertForbidden();
    }

    public function test_super_admin_can_access_financeiro_dashboard(): void
    {
        $this->seed(PermissionSeeder::class);

        $user = User::factory()->create();
        $user->syncRoles(['super-admin']);

        $response = $this->actingAs($user)->get('/financeiro');

        $response->assertOk();
    }

    public function test_admin_cannot_assign_admin_or_super_admin_role(): void
    {
        $this->seed(PermissionSeeder::class);

        $admin = User::factory()->create();
        $target = User::factory()->create();

        $admin->syncRoles(['admin']);

        $this->actingAs($admin);

        $this->expectException(AuthorizationException::class);

        $target->assignRole('super-admin');
    }
}
