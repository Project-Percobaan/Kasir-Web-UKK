<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $role)
{
    // Cek apakah user sudah login DAN punya role yang sesuai
    if (auth()->check() && auth()->user()->role == $role) {
        return $next($request); // Lanjut ke halaman yang diminta
    }

    // Kalau gak sesuai, lempar ke dashboard atau kasih error
    return redirect('/dashboard')->with('error', 'Kamu gak punya akses ke sini!');
}
}
