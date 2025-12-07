<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = auth()->user();
        
        if (empty($roles)) {
            return $next($request);
        }

        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        $redirects = [
            'admin' => 'admin.dashboard',
            'mitra' => 'mitra.dashboard',
            'user' => 'user.dashboard',
        ];

        if (isset($redirects[$user->role])) {
            return redirect()->route($redirects[$user->role])
                ->with('error', 'Akses ditolak!');
        }

        return redirect('/')->with('error', 'Akses ditolak!');
    }
}