<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthAffiliator
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->account_type == 3) {
            return $next($request);
        }

        return redirect('/member')->with('error', 'Akses ditolak.');
    }
}