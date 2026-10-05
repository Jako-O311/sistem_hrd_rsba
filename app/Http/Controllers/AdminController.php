<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    //menampilkan data tabel kategori ruang
    public function dashboard_index() {
        $kategoriRuang = DB::table('kategori_ruang')->get();
        $kategoriDokumenInt = DB::table('kategori_berkas_int')->get();
        $kategoriDokumenEks = DB::table('kategori_berkas_eks')->get();
        return view('admin.dashboard', compact('kategoriRuang', 'kategoriDokumenInt', 'kategoriDokumenEks'));
    }
    public function kategoriRuang_index() {
        $kategoriRuang = DB::table('kategori_ruang')->get();
        return view('admin.kategori_ruang.index', compact('kategoriRuang'));
    }
    public function kategoriDokumenInt_index() {
        $kategoriDokumenInt = DB::table('kategori_berkas_int')->get();
        return view('', compact('kategoriDokumenInt'));
    }
    public function kategoriDokumenEks_index() {
        $kategoriDokumenEks = DB::table('kategori_berkas_eks')->get();
        return view('', compact('kategoriDokumenEks'));
    }
    // masuk halaman tambah kategori ruang
    public function kategoriRuang_create() {
        return view('admin.kategori_ruang.create');
    }
    // store data baru kategori ruang
    public function kategoriRuang_store(Request $request) {
        // validasi data
        $data = $request->validate([
            // 'id' => 'nullable|integer',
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
    // masuk halaman edit kategori ruang
    public function kategoriRuang_edit($id) {
        $dataRuang = DB::table('kategori_ruang')->where('id', $id)->first();
        return view('admin.kategori_ruang.edit', compact('dataRuang'));
    }
    // edit data kategori ruang --rusak, perlu perbaikan
    public function kategoriRuang_update(Request $request, $id) {
        // validasi data
        $request->validate([
            'id' => 'required|integer',
            'nama_ruang' => 'required',
        ]);
        DB::table('kategori_ruang')->where('id', $id)->update([
            'id' => $request->id,
            'nama_ruang' => $request->nama_ruang,
        ]);
        return redirect()->route('admin.dashboard')->with('success', 'Data ruang berhasil ditambahkan.');
    }
    // menghapus data alat medis
    public function kategoriRuang_destroy($id) {
        DB::table('kategori_ruang')->where('id', $id)->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Data alat medis berhasil dihapus.');
    }
}
