<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next, ...$roles)
{
    // Jika user sudah login dan role-nya ada dalam daftar yang diizinkan
    if (auth()->check() && in_array(auth()->user()->role, $roles)) {
        return $next($request);
    }

    // Kalau nggak punya akses, lempar ke dashboard atau login
    return redirect('/dashboard')->with('error', 'Kamu nggak punya akses ke halaman ini, bubb!');
}
}
