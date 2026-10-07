<?php

namespace App\Http\Controllers;

use Illuminate\Auth\GenericUser;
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
        // ambil data akun database
        // $dataPegawai = DB::table('pegawai')->where('nrp', $request->nrp)->first();
        // if(Auth::attempt($request->only('username', 'password'))){
        //     return redirect('pegawai');
        // }
        $validate = $request->validate([
        // $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);
        // dd($validate);
        // cek kredensial akun profil
        // $validate = $request->only('username', 'password');
        if (Auth::guard('pegawai')->attempt($validate)) {
            // dd(11);

            // Auth::login($request);
            // $request->session()->regenerate();
            // dd($request);
            // dd(Auth::check());

            // cek otoritas untuk masuk ke halaman masing-masing
            if (Auth::guard('pegawai')->user()->id_otoritas == 1) {
                return redirect('profil');
            } elseif(Auth::guard('pegawai')->user()->id_otoritas == 2) {
                return redirect('profil');
            } elseif (Auth::guard('pegawai')->user()->id_otoritas == 3) {
                return redirect('alat_medis');
            }
        }
        // if (Auth::guard('pegawai')->attempt(['username' => $request->username, 'password' => $request->password])){
        //     // cek otoritas untuk masuk ke halaman masing-masing
        //     if (Auth::guard('pegawai')->user()->id_otoritas == 1) {
        //         return redirect('profil');
        //     } elseif(Auth::guard('pegawai')->user()->id_otoritas == 2) {
        //         return redirect('profil');
        //     } elseif (Auth::guard('pegawai')->user()->id_otoritas == 3) {
        //         return redirect('alat_medis');
        //     }
        // }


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
        return redirect('login');
    }
    // fungsi list data akun ke dashboard
    public function dashboard_index() {
        // $data_login = Auth::guard('pegawai')->user();
        // dd($data_login);
        $login = Auth::guard('pegawai')->id();
        $data = DB::table('pegawai')->join('otoritas', 'otoritas.id', '=', 'pegawai.id_otoritas')
        ->where('pegawai.id', $login)
        ->select('pegawai.*', 'otoritas.nama_otoritas as otoritas')
        ->get();
        // dd($data);
        return view('dashboard', compact('data'));
    }
}
