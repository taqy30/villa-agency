<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsUser
{
    /**
     * Handle an incoming request.
     * Memastikan user sudah login dan memiliki role 'user'
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
        }

        /** @var User $user */
        $user = Auth::user();
        
        if (!$user->isUser()) {
            // Jika bukan user biasa, redirect sesuai role
            if ($user->isAdmin()) {
                return redirect()->route('site.home')->with('error', 'Admin tidak dapat mengakses halaman ini.');
            }
            abort(403, 'Akses ditolak. Hanya user yang dapat mengakses halaman ini.');
        }

        return $next($request);
    }
}
