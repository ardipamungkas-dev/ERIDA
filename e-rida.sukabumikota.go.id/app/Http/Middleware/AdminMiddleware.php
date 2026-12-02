<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Jika belum login atau role bukan admin → redirect ke login
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('login');
        }

        return $next($request);
    }
}
