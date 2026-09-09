<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    // menampilkan halaman login
    public function index()
    {
        // if (Auth::guard('pegawai')->check() != null){
        //     return redirect('pegawai');
        // }
        return view('login');
    }
    // fungsi login akun
    public function postlogin(Request $request){
        // if(Auth::attempt($request->only('username', 'password'))){
        //     return redirect('pegawai');
        // }
        // $validate = $request->validate([
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);
        // cek kredensial akun profil
        // $kredensial = $request->only('username', 'password');
        // if (Auth::attempt(
        //     $kredensial
        //     // [
        //     // 'username' => $request->username,
        //     // 'password' => $request->password,
        //     // ]
        // )) {
        //     return redirect('/profil');
        // }
        if (Auth::guard('pegawai')->attempt(['username' => $request->username, 'password' => $request->password])){
            // cek otoritas untuk masuk ke halaman masing-masing
            if (Auth::guard('pegawai')->user()->id_otoritas == 1) {
                return redirect('profil');
            } elseif(Auth::guard('pegawai')->user()->id_otoritas == 2) {
                return redirect('profil');
            } elseif (Auth::guard('pegawai')->user()->id_otoritas == 3) {
                return redirect('alat_medis');
            }
        }


        // // Perbaikan login sementara - perlu kode yang lebih aman
        // $credentials = $request->only('username', 'password');
        // // Cek data user langsung dari tabel database via DB facade
        // $user = DB::table('pegawai')->where('username', $credentials['username'])->first();
        // if ($user && password_verify($credentials['password'], $user->password)) {
        //     // Login user secara manual berdasarkan ID/data row database
        //     // Catatan: Cara ini butuh object user atau implementasi contract Authenticatable,
        //     // atau cara paling aman tanpa model adalah Auth::loginUsingId($user->id)
        //     Auth::loginUsingId($user->nrp);
        //     dd($request->all(),2222);
        //     return redirect()->intended('profil');
        // }
        return redirect()->back()->withErrors(['msg' =>['Username atau password tidak cocok']]);
    }
    // fungsi logout
    public function logout(Request $request){
        // Auth::logout();
        if (Auth::guard('pegawai')->check()){
            Auth::guard('pegawai')->logout();
        }
        return redirect('/');
    }
}
