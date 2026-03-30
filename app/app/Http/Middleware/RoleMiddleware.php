<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role  Le rôle requis pour accéder à la route
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Vérifier si l'utilisateur est connecté
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Vérifier si le rôle de l'utilisateur correspond au rôle requis
        // On suppose que ta relation s'appelle 'role' dans le modèle User
        if (Auth::user()->role->nom !== $role) {
            // Si le rôle ne correspond pas, on redirige ou on affiche une erreur 403
            abort(403, "Action non autorisée. Vous n'avez pas le rôle : $role");
        }

        return $next($request);
    }
}