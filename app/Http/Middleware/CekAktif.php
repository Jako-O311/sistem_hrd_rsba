<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CekAktif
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
        // cek apakah status pegawai masih aktif bekerja
        // dd(Auth::guard('pegawai')->user()->status_aktif);
        $status = Auth::guard('pegawai')->user();
        // dd($status);
        if ($status->status_aktif !== 1) {
            // dd($status);
            if ($status->id_otoritas == 1) {
                // dd('yodayo1');
                if (!$request->routeIs('admin.dashboard')) {
                    // dd('yodayo');
                    return redirect()->route('admin.dashboard')
                    ->with('msg', 'Akun Anda tidak aktif. Anda hanya dapat mengakses halaman dashboard.');
                }
            } else {
                // dd('yodayo2');
                if (!$request->routeIs('dashboard')) {
                    return redirect()->route('dashboard')
                    ->with('msg', 'Akun Anda tidak aktif. Anda hanya dapat mengakses halaman dashboard.');
                }
            }
            // return redirect('admin.dashboard')->with(['error' => ['Tidak bisa akses menu kelola karena pegawai ini sudah tidak aktif.']]);
        }
        return $next($request);
    }
}
