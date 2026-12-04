<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->estado) {
            auth()->logout();

            return redirect()->route('login')->withErrors(['correo' => 'Tu cuenta ha sido desactivada.']);
        }

        // Si el rol es admin (1) o trabajador (2)
        $userRole = match ((int) $user->id_rol) {
            1 => 'admin',
            2 => 'trabajador',
            default => 'guest',
        };

        if (! in_array($userRole, $roles, true)) {
            abort(403, 'Acceso denegado. No tienes permisos suficientes para acceder a este módulo.');
        }

        return $next($request);
    }
}
