<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserDefaultRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_factory_created_user_receives_low_trust_role_by_default(): void
    {
        $this->seed(PermissionSeeder::class);

        $user = User::factory()->create();

        $this->assertTrue($user->fresh()->hasRole(User::defaultRoleName()));
    }

    public function test_directly_created_user_receives_low_trust_role_by_default(): void
    {
        $this->seed(PermissionSeeder::class);

        $user = User::create([
            'name' => 'Usuario Padrao',
            'email' => 'usuario-padrao@example.com',
            'password' => 'password',
        ]);

        $this->assertTrue($user->fresh()->hasRole(User::defaultRoleName()));
    }
}