<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class EnsureOfficerCanDeleteRecords
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('DELETE') && ! $request->routeIs('profile.destroy')) {
            $user = $request->user();

            abort_unless($user !== null, 401);
            Gate::forUser($user)->authorize('delete-records');
        }

        return $next($request);
    }
}
