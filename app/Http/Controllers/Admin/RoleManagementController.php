<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Historico\RegistrarHistoricoAction;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleManagementController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeSuperAdmin($request);

        $search = trim((string) $request->query('search', ''));
        $permissionsCount = $request->query('permissions_count');
        $sort = (string) $request->query('sort', 'name');
        $direction = strtolower((string) $request->query('direction', 'asc'));

        $allowedSorts = ['id', 'name', 'permissions_count'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'name';
        }

        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'asc';
        }

        $permissionsCount = is_numeric($permissionsCount) ? (int) $permissionsCount : null;

        $roles = Role::with('permissions')
            ->withCount('permissions')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->when($permissionsCount !== null, function ($query) use ($permissionsCount): void {
                $query->has('permissions', '=', $permissionsCount);
            })
            ->orderBy($sort, $direction)
            ->paginate(15)
            ->withQueryString();

        return view('admin.roles.index', compact('roles', 'search', 'permissionsCount', 'sort', 'direction'));
    }

    public function create()
    {
        $this->authorizeSuperAdmin(request());

        $permissions = Permission::query()->orderBy('name')->get();

        return view('admin.roles.create', compact('permissions'));
    }

    public function store(Request $request, RegistrarHistoricoAction $registrarHistorico): RedirectResponse
    {
        $this->authorizeSuperAdmin($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::exists('permissions', 'name')],
            'justificativa' => ['nullable', 'string', 'max:1000'],
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        $registrarHistorico->execute([
            'nome_tabela' => 'roles',
            'tipo_acao' => 'create',
            'descricao' => 'Criacao de role',
            'user_id' => (int) $request->user()?->id,
            'user_nome' => (string) ($request->user()?->name ?? 'Sistema'),
            'registro' => $role->fresh('permissions')?->toArray(),
            'anterior' => null,
            'justificativa' => $request->input('justificativa'),
        ]);

        return redirect()->route('admin.roles.index')->with('msg', 'Role criada com sucesso.');
    }

    public function edit(int $id)
    {
        $this->authorizeSuperAdmin(request());

        $role = Role::with('permissions')->findOrFail($id);
        $permissions = Permission::query()->orderBy('name')->get();

        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    public function update(Request $request, int $id, RegistrarHistoricoAction $registrarHistorico): RedirectResponse
    {
        $this->authorizeSuperAdmin($request);

        $role = Role::findOrFail($id);
        $anterior = $role->load('permissions')->toArray();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($role->id)],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::exists('permissions', 'name')],
            'justificativa' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $role->name = $validated['name'];
        $role->save();
        $role->syncPermissions($validated['permissions'] ?? []);

        $registrarHistorico->execute([
            'nome_tabela' => 'roles',
            'tipo_acao' => 'update',
            'descricao' => 'Atualizacao de role',
            'user_id' => (int) $request->user()?->id,
            'user_nome' => (string) ($request->user()?->name ?? 'Sistema'),
            'registro' => $role->fresh('permissions')?->toArray(),
            'anterior' => $anterior,
            'justificativa' => $validated['justificativa'],
        ]);

        return redirect()->route('admin.roles.index')->with('msg', 'Role atualizada com sucesso.');
    }

    public function destroy(Request $request, int $id, RegistrarHistoricoAction $registrarHistorico): RedirectResponse
    {
        $this->authorizeSuperAdmin(request());

        $role = Role::findOrFail($id);
        $anterior = $role->load('permissions')->toArray();

        if (in_array($role->name, ['super-admin', 'admin'], true)) {
            return redirect()->route('admin.roles.index')->with('error', 'Esta role nao pode ser excluida.');
        }

        $validated = $request->validate([
            'justificativa' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $role->delete();

        $registrarHistorico->execute([
            'nome_tabela' => 'roles',
            'tipo_acao' => 'delete',
            'descricao' => 'Exclusao de role',
            'user_id' => (int) $request->user()?->id,
            'user_nome' => (string) ($request->user()?->name ?? 'Sistema'),
            'registro' => null,
            'anterior' => $anterior,
            'justificativa' => $validated['justificativa'],
        ]);

        return redirect()->route('admin.roles.index')->with('msg', 'Role excluida com sucesso.');
    }

    private function authorizeSuperAdmin(Request $request): void
    {
        if (! $request->user() || ! $request->user()->hasRole('super-admin')) {
            throw new AuthorizationException('Apenas super-admin pode gerenciar roles.');
        }
    }
}
