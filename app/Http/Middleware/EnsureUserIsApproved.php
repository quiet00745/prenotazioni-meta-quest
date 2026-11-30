<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chi non è ancora stato accettato dal prof (o è stato rifiutato)
 * non vede l'app: viene mandato alla pagina "Richiesta di accesso".
 */
class EnsureUserIsApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->status !== 'approvato') {
            return redirect()->route('access.pending');
        }

        return $next($request);
    }
}
