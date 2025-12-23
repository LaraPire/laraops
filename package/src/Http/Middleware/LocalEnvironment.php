<?php

namespace LaraOps\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LocalEnvironment
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!app()->environment('local')) {
            abort(404, 'LaraOps is only available in local development environment.');
        }

        if (!config('laraops.enabled', true)) {
            abort(404, 'LaraOps is disabled.');
        }

        return $next($request);
    }
}