<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Authenticate
{
    public function handle(Request $request, Closure $next)
    {
        // kalau belum login
        if (!Auth::check()) {

            // simpan tujuan
            session(['url.intended' => $request->fullUrl()]);

            return redirect('/login');
        }

        return $next($request);
    }
}