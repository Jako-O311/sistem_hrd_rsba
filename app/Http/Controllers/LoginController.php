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

            // if (Auth::guard('pegawai')->user()->status_aktif == 0) {
            //     Auth::guard('pegawai')->logout(); // bugfix agar token login tetap dihapus
            //     return redirect('login')->withErrors(['msg' => ['Pegawai ini sudah tidak aktif.']]);
            // }
            if (Auth::guard('pegawai')->user()->id_otoritas == 1) {
                return redirect('admin/dashboard');
            } elseif(Auth::guard('pegawai')->user()->id_otoritas == 2) {
                return redirect('dashboard');
            } elseif (Auth::guard('pegawai')->user()->id_otoritas == 3) {
                return redirect('dashboard');
            } elseif (Auth::guard('pegawai')->user()->id_otoritas == 4) {
                return redirect('dashboard');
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
    // menampilkan isi dokumen CU
    public function dokumenCU_show() {
        $data_login = Auth::guard('pegawai')->user();
        // dd($data_login);
        if (!$data_login->cu) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $data_login->cu; // path berkas di tabel database
        $publicPath = public_path('uploads/cu/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }
    // menampilkan isi dokumen Kontrak Kerja
    public function dokumenKontrak_show() {
        $data_login = Auth::guard('pegawai')->user();
        if (!$data_login->kontrak_kerja) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $data_login->kontrak_kerja; // path berkas di tabel database
        $publicPath = public_path('uploads/kontrak_kerja/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }
    // menampilkan isi dokumen Sertifikat
    public function dokumenSertifikat_show() {
        $data_login = Auth::guard('pegawai')->user();
        if (!$data_login->sertifikat) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $data_login->sertifikat; // path berkas di tabel database
        $publicPath = public_path('uploads/sertifikat/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }
    // menampilkan isi dokumen Surat Keputusan
    public function dokumenKeputusan_show() {
        $data_login = Auth::guard('pegawai')->user();
        if (!$data_login->surat_keputusan) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $data_login->surat_keputusan; // path berkas di tabel database
        $publicPath = public_path('uploads/surat_keputusan/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }
    // menampilkan isi dokumen SIP
    public function dokumenSIP_show() {
        $data_login = Auth::guard('pegawai')->user();
        if (!$data_login->sip) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $data_login->sip; // path berkas di tabel database
        $publicPath = public_path('uploads/sip/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }
    // menampilkan isi dokumen STR
    public function dokumenSTR_show() {
        $data_login = Auth::guard('pegawai')->user();
        if (!$data_login->str) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $data_login->str; // path berkas di tabel database
        $publicPath = public_path('uploads/str/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }// menampilkan isi dokumen lain
    public function dokumenLain_show() {
        $data_login = Auth::guard('pegawai')->user();
        if (!$data_login->dokumen_lain) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $data_login->dokumen_lain; // path berkas di tabel database
        $publicPath = public_path('uploads/dokumen_lain/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }
}
