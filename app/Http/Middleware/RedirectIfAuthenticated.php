<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();

                if ($user && $user->role === 'admin') {
                    return redirect()->route('dashboard');
                } elseif ($user && $user->role === 'teacher') {
                    return redirect()->route('dashboard');
                } elseif ($user && $user->role === 'student') {
                    return redirect()->route('dashboard');
                }

                // fallback
                return redirect('/dashboard');
            }
        }

        return $next($request);
    }
}
