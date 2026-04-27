<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_edit_super_admin_user(): void
    {
        $this->seed(PermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->syncRoles(['admin']);

        $superAdmin = User::factory()->create();
        $superAdmin->syncRoles(['super-admin']);

        $response = $this->actingAs($admin)->get(route('admin.users.edit', $superAdmin->id));

        $response->assertForbidden();
    }

    public function test_admin_cannot_delete_super_admin_user(): void
    {
        $this->seed(PermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->syncRoles(['admin']);

        $superAdmin = User::factory()->create();
        $superAdmin->syncRoles(['super-admin']);

        $response = $this->actingAs($admin)->post(route('admin.users.destroy', $superAdmin->id));

        $response->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $superAdmin->id]);
    }

    public function test_admin_cannot_assign_admin_role_during_user_creation(): void
    {
        $this->seed(PermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->syncRoles(['admin']);

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Novo Admin',
            'email' => 'novo.admin@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'roles' => ['admin'],
        ]);

        $response->assertForbidden();
    }

    public function test_super_admin_can_assign_admin_role_during_user_creation(): void
    {
        $this->seed(PermissionSeeder::class);

        $superAdmin = User::factory()->create();
        $superAdmin->syncRoles(['super-admin']);

        $response = $this->actingAs($superAdmin)->post(route('admin.users.store'), [
            'name' => 'Admin Permitido',
            'email' => 'admin.permitido@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'roles' => ['admin'],
        ]);

        $response->assertRedirect(route('admin.users.index'));

        $createdUser = User::where('email', 'admin.permitido@example.com')->first();
        $this->assertNotNull($createdUser);
        $this->assertTrue($createdUser->hasRole('admin'));
    }
}
