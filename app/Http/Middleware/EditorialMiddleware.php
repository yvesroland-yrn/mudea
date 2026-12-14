<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Réserve l'accès au Responsable éditorial (validation des publications).
 */
class EditorialMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->canPublish()) {
            return $next($request);
        }

        abort(403, 'Seul le Responsable éditorial peut valider et publier les contenus publics.');
    }
}
