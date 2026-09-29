<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    //menampilkan data tabel kategori ruang
    public function dashboard_index() {
        $kategori_ruang = DB::table('kategori_ruang')->get();
        return view('admin.dashboard', compact('kategori_ruang'));
    }
}
