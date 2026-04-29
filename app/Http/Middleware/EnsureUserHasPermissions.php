<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasPermissions
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->getAllPermissions()->isEmpty()) {
            return redirect()->route('nao-autorizado');
        }

        return $next($request);
    }
}