<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            return match (Auth::user()->account_type) {
                1 => redirect('/dashboard-admin'),      // admin
                3 => redirect('/member'),   // affiliator
                default => redirect('/dashboard-user'),     // user biasa
            };
        }

        return $next($request);
    }
}