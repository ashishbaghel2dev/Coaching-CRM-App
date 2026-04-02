<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
   // If not logged in
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // If logged in but not admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        
        return $next($request);
    }
}
