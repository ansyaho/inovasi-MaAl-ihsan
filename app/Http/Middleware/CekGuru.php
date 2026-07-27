<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CekGuru
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Jika TIDAK login sebagai guru, tolak akses!
        if (!Auth::guard('guru')->check()) {
            return redirect()->route('login')->with('error', 'Anda tidak memiliki akses ke halaman Guru.');
        }

        return $next($request);
    }
}
