<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;

class PermissionManagementController extends Controller
{
    public function index(Request $request)
    {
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
        return view('admin.permissions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:permissions,name'],
        ]);

        Permission::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        return redirect()->route('admin.permissions.index')->with('msg', 'Permissao criada com sucesso.');
    }

    public function edit(int $id)
    {
        $permission = Permission::findOrFail($id);

        return view('admin.permissions.edit', compact('permission'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $permission = Permission::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('permissions', 'name')->ignore($permission->id)],
        ]);

        $permission->name = $validated['name'];
        $permission->save();

        return redirect()->route('admin.permissions.index')->with('msg', 'Permissao atualizada com sucesso.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $permission = Permission::findOrFail($id);

        if (in_array($permission->name, ['ver-usuarios', 'criar-usuarios', 'editar-usuarios', 'excluir-usuarios', 'ver-roles', 'criar-roles', 'editar-roles', 'excluir-roles'], true)) {
            return redirect()->route('admin.permissions.index')->with('error', 'Esta permissao base nao pode ser excluida.');
        }

        $permission->delete();

        return redirect()->route('admin.permissions.index')->with('msg', 'Permissao excluida com sucesso.');
    }
}
