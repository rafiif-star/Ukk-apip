<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PetugasMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->isPetugas()) {
            return $next($request);
        }

        abort(403, 'Unauthorized access. You must be a petugas (staff) to access this page.');
    }
}
