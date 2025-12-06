<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        if (Auth::user()->isAdmin()) {
            return $next($request);
        }

        // Jika warga mencoba akses route admin, redirect ke warga dashboard
        return redirect()->route('warga.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman admin.');
    }
}