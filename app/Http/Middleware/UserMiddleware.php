<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->role === 'user') {
            return $next($request);
        }

        if (auth()->check()) {
            $user = auth()->user();
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('error', 'Admin tidak bisa akses halaman user.');
            } elseif ($user->role === 'mitra') {
                return redirect()->route('mitra.dashboard')->with('error', 'Mitra tidak bisa akses halaman user.');
            }
        }

        return redirect('/login')->with('error', 'Silakan login sebagai user terlebih dahulu.');
    }
}