<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CekOtoritas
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
        // $status = DB::table('pegawai')->where('id', auth()->user()->status_aktif)->first();
        if (Auth::guard('pegawai')->user()->status_aktif == 0) {
            return redirect('/')->with('error', 'Pegawai ini sudah tidak aktif.');
        }
        return $next($request);
    }
}
