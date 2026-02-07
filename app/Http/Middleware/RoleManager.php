<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // Yeh line bohot zaroori hai

class RoleManager
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Auth check karne ka sahi tareeqa
        if (Auth::check() && Auth::user()->role == $role) {
            return $next($request);
        }

        return redirect('/dashboard');
    }
}