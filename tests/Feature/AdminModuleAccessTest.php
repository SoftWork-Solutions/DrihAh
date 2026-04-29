<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminModuleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_users_management(): void
    {
        $this->seed(PermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->syncRoles(['admin']);

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertOk();
    }

    public function test_admin_cannot_access_roles_management(): void
    {
        $this->seed(PermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->syncRoles(['admin']);

        $response = $this->actingAs($admin)->get(route('admin.roles.index'));

        $response->assertForbidden();
    }

    public function test_super_admin_can_access_roles_management(): void
    {
        $this->seed(PermissionSeeder::class);

        $superAdmin = User::factory()->create();
        $superAdmin->syncRoles(['super-admin']);

        $response = $this->actingAs($superAdmin)->get(route('admin.roles.index'));

        $response->assertOk();
    }

    public function test_common_user_can_edit_own_profile(): void
    {
        $this->seed(PermissionSeeder::class);

        $user = User::factory()->create([
            'name' => 'Usuario Comum',
            'email' => 'comum@example.com',
        ]);
        $user->syncRoles(['atendente']);

        $response = $this->actingAs($user)->post(route('perfil.update'), [
            'name' => 'Usuario Atualizado',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect(route('perfil.edit'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Usuario Atualizado',
            'email' => 'comum@example.com',
        ]);
    }

    public function test_common_user_cannot_access_admin_module(): void
    {
        $this->seed(PermissionSeeder::class);

        $user = User::factory()->create();
        $user->syncRoles(['atendente']);

        $response = $this->actingAs($user)->get(route('admin.users.index'));

        $response->assertForbidden();
    }
}
