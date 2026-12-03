<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Si el usuario tiene alguno de los roles permitidos
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Si es admin tiene acceso a todo
        if ($user->role === 'admin') {
            return $next($request);
        }

        abort(403, 'Acceso no autorizado: Su rol (' . $user->role . ') no cuenta con los permisos necesarios para realizar esta acción.');
    }
}