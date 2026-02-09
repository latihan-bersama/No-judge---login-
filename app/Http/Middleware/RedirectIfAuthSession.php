<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthSession
{
    public function handle(Request $request, Closure $next)
    {
        // SUDAH LOGIN → JANGAN BOLEH KE LOGIN
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
