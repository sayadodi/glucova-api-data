<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('admin.login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Pastikan user adalah admin
        if (!Auth::user()->isAdmin()) {
            // Jika dia login tetapi bukan admin, logout dan redirect dengan error
            Auth::logout();
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Halaman ini hanya untuk Administrator.');
        }

        return $next($request);
    }
}
