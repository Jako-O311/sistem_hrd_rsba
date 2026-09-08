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
        } elseif (Auth::guard('pegawai')->user()->id_otoritas == 1) {
            return app()->make(IsSDM::class)->handle($request, function ($request) use ($next) {
                return $next($request);
            });
        } elseif (Auth::guard('pegawai')->user()->id_otoritas == 2) {
            return app()->make(IsIPRS::class)->handle($request, function ($request) use ($next) {
                return $next($request);
            });
        }
        // what the hell am i thinking!?, this is a bad code and bad idea all around. There is no logic in this except my dwindling sanity
    }
}
