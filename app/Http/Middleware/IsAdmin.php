<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Auth::guard('pegawai')->user()->status_aktif == 0) {
            return redirect('/')->with('error', 'Pegawai ini sudah tidak aktif.');
        } elseif (Auth::guard('pegawai')->user()->id_otoritas == 3) {
            return $next($request);
        }
        return redirect('/404');
    }
}
