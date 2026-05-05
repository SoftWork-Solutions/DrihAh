<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class AdminAdditionalModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_access_historicos_permissions_and_postmark_pages(): void
    {
        $this->seed(PermissionSeeder::class);

        $superAdmin = User::factory()->create();
        $superAdmin->syncRoles(['super-admin']);

        $permission = Permission::firstOrCreate([
            'name' => 'permissao-temporaria-teste',
            'guard_name' => 'web',
        ]);

        $this->actingAs($superAdmin)->get(route('admin.historicos.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.permissions.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.permissions.create'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.permissions.edit', $permission->id))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.postmark.index'))->assertOk();
    }

    public function test_admin_cannot_access_super_admin_only_modules(): void
    {
        $this->seed(PermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->syncRoles(['admin']);

        $permission = Permission::firstOrCreate([
            'name' => 'permissao-bloqueio-admin-teste',
            'guard_name' => 'web',
        ]);

        $this->actingAs($admin)->get(route('admin.permissions.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.permissions.create'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.permissions.edit', $permission->id))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.postmark.index'))->assertForbidden();
    }
}
