<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            abort(403);
        }

        if (! auth()->user()->isAdmin()) {
            abort(403, 'Sizda bu sahifaga kirish huquqi yo‘q.');
        }

        return $next($request);
    }
}
