<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('user_login') || session('user_role') !== 'admin') {
            return redirect('/')->withErrors(['email' => 'Akses ditolak. Anda bukan admin.']);
        }

        return $next($request);
    }
}
