<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            // servicos
            'ver-servicos',
            'criar-servicos',
            'editar-servicos',
            'excluir-servicos',
            // clientes
            'ver-clientes',
            'criar-clientes',
            'editar-clientes',
            'excluir-clientes',
            // orcamentos
            'ver-orcamentos',
            'criar-orcamentos',
            'editar-orcamentos',
            'excluir-orcamentos',
            // comandas / ordens de servico
            'ver-os',
            'criar-os',
            'editar-os',
            'excluir-os',
            // usuarios
            'ver-usuarios',
            'criar-usuarios',
            'editar-usuarios',
            'excluir-usuarios',
            // roles
            'ver-roles',
            'criar-roles',
            'editar-roles',
            'excluir-roles',
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
            ]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $atendente = Role::firstOrCreate(['name' => 'atendente', 'guard_name' => 'web']);
        $atendente_low_trust = Role::firstOrCreate(['name' => 'atendente_low_trust', 'guard_name' => 'web']);
        $financeiro = Role::firstOrCreate(['name' => 'financeiro', 'guard_name' => 'web']);
        $financeiro_atendente = Role::firstOrCreate(['name' => 'financeiro-atendente', 'guard_name' => 'web']);

        $superAdmin->syncPermissions(Permission::where('guard_name', 'web')->pluck('name')->all());

        // Admin recebe todas as permissoes exceto gerenciamento de roles e usuarios.
        $admin->syncPermissions([
            'ver-servicos',
            'criar-servicos',
            'editar-servicos',
            'excluir-servicos',
            'ver-clientes',
            'criar-clientes',
            'editar-clientes',
            'excluir-clientes',
            'ver-orcamentos',
            'criar-orcamentos',
            'editar-orcamentos',
            'excluir-orcamentos',
            'ver-os',
            'criar-os',
            'editar-os',
            'excluir-os',
            'ver-usuarios',
        ]);

        $atendente->syncPermissions([
            //servicos
            'ver-servicos',
            'criar-servicos',
            'editar-servicos',
            //clientes
            'ver-clientes',
            'criar-clientes',
            'editar-clientes',
            //orcamentos
            'ver-orcamentos',
            'criar-orcamentos',
            'editar-orcamentos',
            //ordens de servico
            'ver-os',
            'criar-os',
            'editar-os',
        ]);

        $atendente_low_trust->syncPermissions([
            //servicos
            'ver-servicos',
            //clientes
            'ver-clientes',
            'criar-clientes',
            'editar-clientes',
            //orcamentos
            'ver-orcamentos',
            'criar-orcamentos',
            'editar-orcamentos',
            //ordens de servico
            'ver-os',
            'criar-os',
            'editar-os',
        ]);

        $financeiro->syncPermissions([
            //orcamentos
            'ver-orcamentos',
            'criar-orcamentos',
            'editar-orcamentos',
            'excluir-orcamentos',

        ]);

        $financeiro_atendente->syncPermissions([
            //orcamentos    
            'ver-orcamentos',
            'criar-orcamentos',
            'editar-orcamentos',
            'excluir-orcamentos',
            
            //os
            'ver-os',
            'criar-os',
            'editar-os',
            'excluir-os',
        ]);



        // Garante pelo menos um super-admin inicial apos seed.
        $primaryUser = User::where('email', 'admin@admin.com')->first() ?? User::query()->oldest('id')->first();

        if ($primaryUser) {
            $primaryUser->syncRoles(['super-admin']);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
