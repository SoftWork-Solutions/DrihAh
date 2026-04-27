<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Historico\RegistrarHistoricoAction;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;

class PermissionManagementController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeSuperAdmin($request);

        $search = trim((string) $request->query('search', ''));
        $sort = (string) $request->query('sort', 'name');
        $direction = strtolower((string) $request->query('direction', 'asc'));

        $allowedSorts = ['id', 'name'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'name';
        }

        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'asc';
        }

        $permissions = Permission::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy($sort, $direction)
            ->paginate(20)
            ->withQueryString();

        return view('admin.permissions.index', compact('permissions', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        $this->authorizeSuperAdmin(request());

        return view('admin.permissions.create');
    }

    public function store(Request $request, RegistrarHistoricoAction $registrarHistorico): RedirectResponse
    {
        $this->authorizeSuperAdmin($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:permissions,name'],
            'justificativa' => ['nullable', 'string', 'max:1000'],
        ]);

        $permission = Permission::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        $registrarHistorico->execute([
            'nome_tabela' => 'permissions',
            'tipo_acao' => 'create',
            'descricao' => 'Criacao de permissao',
            'user_id' => (int) $request->user()?->id,
            'user_nome' => (string) ($request->user()?->name ?? 'Sistema'),
            'registro' => $permission->toArray(),
            'anterior' => null,
            'justificativa' => $request->input('justificativa'),
        ]);

        return redirect()->route('admin.permissions.index')->with('msg', 'Permissao criada com sucesso.');
    }

    public function edit(int $id)
    {
        $this->authorizeSuperAdmin(request());

        $permission = Permission::findOrFail($id);

        return view('admin.permissions.edit', compact('permission'));
    }

    public function update(Request $request, int $id, RegistrarHistoricoAction $registrarHistorico): RedirectResponse
    {
        $this->authorizeSuperAdmin($request);

        $permission = Permission::findOrFail($id);
        $anterior = $permission->toArray();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('permissions', 'name')->ignore($permission->id)],
            'justificativa' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $permission->name = $validated['name'];
        $permission->save();

        $registrarHistorico->execute([
            'nome_tabela' => 'permissions',
            'tipo_acao' => 'update',
            'descricao' => 'Atualizacao de permissao',
            'user_id' => (int) $request->user()?->id,
            'user_nome' => (string) ($request->user()?->name ?? 'Sistema'),
            'registro' => $permission->toArray(),
            'anterior' => $anterior,
            'justificativa' => $validated['justificativa'],
        ]);

        return redirect()->route('admin.permissions.index')->with('msg', 'Permissao atualizada com sucesso.');
    }

    public function destroy(Request $request, int $id, RegistrarHistoricoAction $registrarHistorico): RedirectResponse
    {
        $this->authorizeSuperAdmin(request());

        $permission = Permission::findOrFail($id);
        $anterior = $permission->toArray();

        if (in_array($permission->name, ['ver-usuarios', 'criar-usuarios', 'editar-usuarios', 'excluir-usuarios', 'ver-roles', 'criar-roles', 'editar-roles', 'excluir-roles'], true)) {
            return redirect()->route('admin.permissions.index')->with('error', 'Esta permissao base nao pode ser excluida.');
        }

        $validated = $request->validate([
            'justificativa' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $permission->delete();

        $registrarHistorico->execute([
            'nome_tabela' => 'permissions',
            'tipo_acao' => 'delete',
            'descricao' => 'Exclusao de permissao',
            'user_id' => (int) $request->user()?->id,
            'user_nome' => (string) ($request->user()?->name ?? 'Sistema'),
            'registro' => null,
            'anterior' => $anterior,
            'justificativa' => $validated['justificativa'],
        ]);

        return redirect()->route('admin.permissions.index')->with('msg', 'Permissao excluida com sucesso.');
    }

    private function authorizeSuperAdmin(Request $request): void
    {
        if (! $request->user() || ! $request->user()->hasRole('super-admin')) {
            throw new AuthorizationException('Apenas super-admin pode gerenciar permissoes.');
        }
    }
}
