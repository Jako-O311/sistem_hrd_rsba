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
    // masuk halaman tambah kategori ruang
    public function kategoriRuang_create() {
        return view('admin.kategori_ruang.create');
    }

    public function kategoriRuang_store(Request $request) {
        // validasi data
        $data = $request->validate([
            'id' => 'nullable|integer|unique:kategori_ruang,id',
            'nama_ruang' => 'required',
        ]);
        // cek apakah form id kosong atau tidak
        if ($request->filled('id')) {
            $data['id'] = $request->input('id');
        }
        // menyimpan data ke database
        DB::table('kategori_ruang')->insert([
            $data
        ]);
        return redirect()->route('admin.dashboard')->with('success', 'Data ruang berhasil ditambahkan.');
    }
}
