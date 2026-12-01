<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TaskRequestMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check whether the request is coming from a browser
        if (!$request->expectsJson() && !$request->isMethod('GET')) {
            logger('Task request received: ' . $request->method());
        }

        return $next($request);
    }
}