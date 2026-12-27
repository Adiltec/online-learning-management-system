<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Usage in routes: ->middleware('role:admin,manager') */
class RequireRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // An account that was switched off loses access on its next request.
        if (! $user->active) {
            Auth::logout();

            return redirect('/login')->withErrors('This account is disabled.');
        }

        abort_unless($roles === [] || $user->hasRole(...$roles), 403);

        return $next($request);
    }
}
