<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class WargaMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        if (Auth::user()->isWarga()) {
            return $next($request);
        }

        // Jika admin mencoba akses route warga, redirect ke admin dashboard
        return redirect()->route('admin.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman warga.');
    }
}