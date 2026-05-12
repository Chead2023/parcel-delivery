<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Kagua kama user ameingia
        if (!auth()->check()) {
            return redirect('/login');
        }

        // Kagua kama user ana role inayohitajika
        if (!in_array(auth()->user()->role, $roles)) {
            abort(403, 'do not have permission to view this page.');
        }

        return $next($request);
    }
}