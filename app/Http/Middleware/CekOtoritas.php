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
    // pemetaan otoritas akun pegawai ke id integer id_otoritas
    protected $mapOtoritas = [
        'admin' => 1,
        'sdm'   => 2,
        'iprs'  => 3,
        'pegawai' => 4,
    ];

    public function handle($request, Closure $next, ...$otoritas) // memakai ...$otoritas untuk dapat memakai lebih dari satu otoritas sekaligus
    {
        // // cek apakah sudah login
        // dd(Auth::guard('pegawai')->check());
        if (Auth::guard('pegawai')->check() == false) {
            return redirect('login')->withErrors(['msg' =>['Perlu login dahulu.']]);
        }
        // cek apakah status pegawai masih aktif bekerja
        // $status = DB::table('pegawai')->where('id', auth()->user()->status_aktif)->first();
        // if (Auth::guard('pegawai')->user()->status_aktif == 0) {
        //     Auth::guard('pegawai')->logout(); // bugfix agar token login tetap dihapus
        //     return redirect('login')->withErrors(['msg' => ['Pegawai ini sudah tidak aktif.']]);
        // }
        // cek otoritas pegawai
        $akunOtoritas = (int) Auth::guard('pegawai')->user()->id_otoritas;
        // mengubah string nama otoritas di route web menjadi integer
        $izinOtoritas = array_map(function ($izin) {
            return $this->mapOtoritas[$izin] ?? null; // diberi null untuk fallback jika ada otoritas tidak terdaftar untuk jaga-jaga
        }, $otoritas);
        if (in_array($akunOtoritas, $izinOtoritas, true)) {
            // $status = Auth::guard('pegawai')->user()->status_aktif;
            // if ($status !== 1) {
            //     // dd('yodayo');
            //     if (!$request->routeIs('dashboard')) {
            //         // dd('yodayo');
            //         return redirect()->route('dashboard')
            //         ->withErrors('msg', 'Akun Anda tidak aktif. Anda hanya dapat mengakses halaman dashboard.');
            //     }
            //     return redirect('dashboard')->with(['error' => ['Tidak bisa akses menu kelola karena pegawai ini sudah tidak aktif.']]);
            // }
            return $next($request);
        }
        // if (in_array($akunOtoritas, $izinOtoritas, true)) {
        //     return $next($request);
        // }
        abort(403,'Hak akses dilarang.');



        // if (Auth::check() && in_array(Auth::user()->id_otoritas, $otoritas)) { // untuk periksa apakah sudah login dan apa otoritasnya
        //     return $next($request);
        // }
        // elseif (Auth::guard('pegawai')->user()->id_otoritas == 1) {
        //     return app()->make(IsSDM::class)->handle($request, function ($request) use ($next) {
        //         return $next($request);
        //     });
        // } elseif (Auth::guard('pegawai')->user()->id_otoritas == 2) {
        //     return app()->make(IsIPRS::class)->handle($request, function ($request) use ($next) {
        //         return $next($request);
        //     });
        // }
        // what the hell am i thinking!?, this is a bad code and bad idea all around. There is no logic in this except my dwindling sanity
    }
}
