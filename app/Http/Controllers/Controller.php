<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    protected function authorizePermission(string $permission): void
    {
        if (! Auth::check() || ! app(Gate::class)->forUser(Auth::user())->allows($permission)) {
            throw new AuthorizationException('Acesso negado para esta acao.');
        }
    }
}
