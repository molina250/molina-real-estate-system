<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. If not logged in, go to login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Get the role and clean it (removes any hidden database spaces)
        $userRole = strtolower(trim(Auth::user()->role));
        $requiredRole = strtolower(trim($role));

        // 3. If it matches perfectly, let them in
        if ($userRole === $requiredRole) {
            return $next($request);
        }

        // 4. If it fails, zap them to the main traffic controller
        return redirect('/dashboard');
    }
}