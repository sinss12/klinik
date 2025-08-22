<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsAdminDoctor
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'admindoctor') {
            return $next($request);
        }

        return redirect('/login');
    }
}
