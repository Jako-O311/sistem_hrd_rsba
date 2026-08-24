<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;

class LoginController extends Controller
{
    public function index()
    {
        if (Auth::guard('pegawai')->check() != null){
            return redirect('pegawai');
        }
        return view('login');
    }

    public function postlogin(Request $request){

        // if(Auth::attempt($request->only('username', 'password'))){
        //     return redirect('pegawai');
        // }
        $validate = $request->validate([
            'username' => ['required'],
            'password' => ['required']
        ]);

        if (Auth::guard('pegawai')->attempt(['username' => $request->username, 'password' => $request->password])){
            return redirect('pegawai');
        }
        dd($request->all());
        return redirect()->back()->withErrors(['msg' =>['Username atau password tidak cocok']]);
    }

    public function logout(Request $request){
        // Auth::logout();
        if (Auth::guard('pegawai')->check()){
            Auth::guard('pegawai')->logout();
        }
        return redirect('/login');
    }
}
