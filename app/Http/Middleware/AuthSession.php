<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthSession
{
    public function handle(Request $request, Closure $next)
    {
        // BELUM LOGIN → lempar ke login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
