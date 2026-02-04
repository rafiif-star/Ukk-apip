<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class StaffMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isPetugas())) {
            return $next($request);
        }

        return redirect('/')->with('error', 'Unauthorized access');
    }
}
