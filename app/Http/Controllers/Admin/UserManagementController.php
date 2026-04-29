<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Historico\RegistrarHistoricoAction;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    /**
     * Roles que exigem super-admin para gerenciamento direto.
     *
     * @var array<int, string>
     */
    private const PROTECTED_ROLES = ['super-admin', 'admin'];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $role = trim((string) $request->query('role', ''));
        $sort = (string) $request->query('sort', 'name');
        $direction = strtolower((string) $request->query('direction', 'asc'));

        $allowedSorts = ['id', 'name', 'email', 'roles_count'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'name';
        }

        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'asc';
        }

        $users = User::with('roles')
            ->withCount('roles')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($nested) use ($search): void {
                    $nested->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->when($role !== '', function ($query) use ($role): void {
                $query->whereHas('roles', function ($roleQuery) use ($role): void {
                    $roleQuery->where('name', $role);
                });
            })
            ->orderBy($sort, $direction)
            ->paginate(15)
            ->withQueryString();

        $availableRoles = Role::query()->orderBy('name')->pluck('name');

        return view('admin.users.index', compact('users', 'search', 'role', 'availableRoles', 'sort', 'direction'));
    }

    public function create(Request $request)
    {
        $roles = $this->availableRolesFor($request)->get();

        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request, RegistrarHistoricoAction $registrarHistorico): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', Rule::exists('roles', 'name')],
            'justificativa' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        $user->sendEmailVerificationNotification();

        $roles = $validated['roles'] ?? [];

        if ($roles === []) {
            $roles = [User::defaultRoleName()];
        }

        $this->ensureCanAssignProtectedRoles($request, $roles);

        $user->syncRoles($roles);

        $registrarHistorico->execute([
            'nome_tabela' => 'users',
            'tipo_acao' => 'create',
            'descricao' => 'Criacao de usuario',
            'user_id' => (int) $request->user()?->id,
            'user_nome' => (string) ($request->user()?->name ?? 'Sistema'),
            'registro' => $user->fresh('roles')?->toArray(),
            'anterior' => null,
            'justificativa' => $request->input('justificativa'),
        ]);

        return redirect()->route('admin.users.index')->with('msg', 'Usuario criado com sucesso.');
    }

    public function edit(Request $request, int $id)
    {
        $user = User::with('roles')->findOrFail($id);

        $this->ensureCanManageTargetUser($request, $user);

        $roles = $this->availableRolesFor($request)->get();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, int $id, RegistrarHistoricoAction $registrarHistorico): RedirectResponse
    {
        $user = User::findOrFail($id);

        $anterior = $user->load('roles')->toArray();

        $this->ensureCanManageTargetUser($request, $user);

        if ($request->user()?->id === $user->id && $request->filled('roles')) {
            throw new AuthorizationException('Nao e permitido alterar o proprio papel por esta tela.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', Rule::exists('roles', 'name')],
            'justificativa' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        if ($request->user()?->id !== $user->id) {
            $this->ensureCanAssignProtectedRoles($request, $validated['roles'] ?? []);
            $user->syncRoles($validated['roles'] ?? []);
        }

        $registrarHistorico->execute([
            'nome_tabela' => 'users',
            'tipo_acao' => 'update',
            'descricao' => 'Atualizacao de usuario',
            'user_id' => (int) $request->user()?->id,
            'user_nome' => (string) ($request->user()?->name ?? 'Sistema'),
            'registro' => $user->fresh('roles')?->toArray(),
            'anterior' => $anterior,
            'justificativa' => $validated['justificativa'],
        ]);

        return redirect()->route('admin.users.index')->with('msg', 'Usuario atualizado com sucesso.');
    }

    public function destroy(Request $request, int $id, RegistrarHistoricoAction $registrarHistorico): RedirectResponse
    {
        $user = User::findOrFail($id);

        $anterior = $user->load('roles')->toArray();

        $this->ensureCanManageTargetUser($request, $user);

        if ($request->user()?->id === $user->id) {
            return redirect()->route('admin.users.index')->with('error', 'Voce nao pode excluir o proprio usuario.');
        }

        $validated = $request->validate([
            'justificativa' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $user->delete();

        $registrarHistorico->execute([
            'nome_tabela' => 'users',
            'tipo_acao' => 'delete',
            'descricao' => 'Exclusao de usuario',
            'user_id' => (int) $request->user()?->id,
            'user_nome' => (string) ($request->user()?->name ?? 'Sistema'),
            'registro' => null,
            'anterior' => $anterior,
            'justificativa' => $validated['justificativa'],
        ]);

        return redirect()->route('admin.users.index')->with('msg', 'Usuario excluido com sucesso.');
    }

    private function ensureCanManageTargetUser(Request $request, User $target): void
    {
        if (! $request->user() || $request->user()->hasRole('super-admin')) {
            return;
        }

        if ($target->hasAnyRole(self::PROTECTED_ROLES)) {
            throw new AuthorizationException('Apenas super-admin pode gerenciar usuarios com role admin ou super-admin.');
        }
    }

    /**
     * @param array<int, string> $roles
     */
    private function ensureCanAssignProtectedRoles(Request $request, array $roles): void
    {
        if (! $request->user() || $request->user()->hasRole('super-admin')) {
            return;
        }

        if (collect($roles)->intersect(self::PROTECTED_ROLES)->isNotEmpty()) {
            throw new AuthorizationException('Apenas super-admin pode atribuir roles admin ou super-admin.');
        }
    }

    private function availableRolesFor(Request $request)
    {
        return Role::query()
            ->when(! $request->user()?->hasRole('super-admin'), function ($query): void {
                $query->whereNotIn('name', self::PROTECTED_ROLES);
            })
            ->orderBy('name');
    }
}
