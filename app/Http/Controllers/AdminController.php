<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    //menampilkan data tabel kategori ruang
    public function dashboard_index() {
        $kategoriRuang = DB::table('kategori_ruang')->get();
        $kategoriDokumenInt = DB::table('kategori_berkas_int')->get();
        $kategoriDokumenEks = DB::table('kategori_berkas_eks')->get();
        // $data_login = Auth::guard('pegawai')->user();
        // dd($data_login);
        $login = Auth::guard('pegawai')->id();
        $data = DB::table('pegawai')->join('otoritas', 'otoritas.id', '=', 'pegawai.id_otoritas')
        ->where('pegawai.id', $login)
        ->select('pegawai.*', 'otoritas.nama_otoritas as otoritas')
        ->get();
        // dd($data);
        return view('admin.dashboard', compact('kategoriRuang', 'kategoriDokumenInt', 'kategoriDokumenEks', 'data'));
    }
    public function kategoriRuang_index() {
        $kategoriRuang = DB::table('kategori_ruang')->get();
        return view('admin.kategori_ruang.index', compact('kategoriRuang'));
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
        return redirect()->route('admin.ruang.index')->with('success', 'Data ruang berhasil ditambahkan.');
    }
    // masuk halaman edit kategori ruang
    public function kategoriRuang_edit($id) {
        $dataRuang = DB::table('kategori_ruang')->where('id', $id)->first();
        return view('admin.kategori_ruang.edit', compact('dataRuang'));
    }
    // edit data kategori ruang --rusak, perlu perbaikan
    // sudah diperbaiki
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
        return redirect()->route('admin.ruang.index')->with('success', 'Data ruang berhasil dirubah.');
    }
    // menghapus data ruang
    public function kategoriRuang_destroy($id) {
        DB::table('kategori_ruang')->where('id', $id)->delete();
        return redirect()->route('admin.ruang.index')->with('success', 'Kategori ruang berhasil dihapus.');
    }

    // function kategori berkas/dokumen internal
    public function kategoriDokumenInt_index() {
        $kategoriDokumenInt = DB::table('kategori_berkas_int')->get();
        return view('admin.kategori_dokumen_int.index', compact('kategoriDokumenInt'));
    }
    // masuk halaman tambah kategori berkas internal
    public function kategoriDokumenInt_create() {
        return view('admin.kategori_dokumen_int.create');
    }
    // store data baru kategori berkas internal
    public function kategoriDokumenInt_store(Request $request) {
        // validasi data
        $data = $request->validate([
            // 'id' => 'nullable|integer',
            'id' => 'nullable|integer|unique:kategori_berkas_int,id',
            'kategori' => 'required',
        ]);
        // cek apakah form id kosong atau tidak
        if ($request->filled('id')) {
            $data['id'] = $request->input('id');
        }
        // menyimpan data ke database
        DB::table('kategori_berkas_int')->insert([
            $data
        ]);
        return redirect()->route('admin.dok_internal.index')->with('success', 'Kategori dokumen internal berhasil ditambahkan.');
    }
    // masuk halaman edit kategori berkas internal
    public function kategoriDokumenInt_edit($id) {
        $dataKatInternal = DB::table('kategori_berkas_int')->where('id', $id)->first();
        return view('admin.kategori_dokumen_int.edit', compact('dataKatInternal'));
    }
    // edit data kategori berkas internal
    public function kategoriDokumenInt_update(Request $request, $id) {
        // validasi data
        $request->validate([
            'id' => 'required|integer',
            'kategori' => 'required',
        ]);
        DB::table('kategori_berkas_int')->where('id', $id)->update([
            'id' => $request->id,
            'kategori' => $request->kategori,
        ]);
        return redirect()->route('admin.dok_internal.index')->with('success', 'Kategori dokumen internal berhasil dirubah.');
    }
    // menghapus data berkas internal
    public function kategoriDokumenInt_destroy($id) {
        DB::table('kategori_berkas_int')->where('id', $id)->delete();
        return redirect()->route('admin.dok_internal.index')->with('success', 'Kategori dokumen internal berhasil dihapus.');
    }

    // kategori dokumen kerjasama eksternal
    public function kategoriDokumenEks_index() {
        $kategoriDokumenEks = DB::table('kategori_berkas_eks')->get();
        return view('admin.kategori_dokumen_eks.index', compact('kategoriDokumenEks'));
    }
    // masuk halaman tambah kategori berkas internal
    public function kategoriDokumenEks_create() {
        return view('admin.kategori_dokumen_eks.create');
    }
    // store data baru kategori berkas internal
    public function kategoriDokumenEks_store(Request $request) {
        // validasi data
        $data = $request->validate([
            // 'id' => 'nullable|integer',
            'id' => 'nullable|integer|unique:kategori_berkas_eks,id',
            'kategori' => 'required',
        ]);
        // cek apakah form id kosong atau tidak
        if ($request->filled('id')) {
            $data['id'] = $request->input('id');
        }
        // menyimpan data ke database
        DB::table('kategori_berkas_eks')->insert([
            $data
        ]);
        return redirect()->route('admin.dok_eksternal.index')->with('success', 'Data kategori dokumen eksternal berhasil ditambahkan.');
    }
    // masuk halaman edit kategori berkas internal
    public function kategoriDokumenEks_edit($id) {
        $dataKatEksternal = DB::table('kategori_berkas_eks')->where('id', $id)->first();
        return view('admin.kategori_dokumen_eks.edit', compact('dataKatEksternal'));
    }
    // edit data kategori berkas internal
    public function kategoriDokumenEks_update(Request $request, $id) {
        // validasi data
        $request->validate([
            'id' => 'required|integer',
            'kategori' => 'required',
        ]);
        DB::table('kategori_berkas_eks')->where('id', $id)->update([
            'id' => $request->id,
            'kategori' => $request->kategori,
        ]);
        return redirect()->route('admin.dok_eksternal.index')->with('success', 'kategori dokumen eksternal berhasil dirubah.');
    }
    // menghapus data berkas internal
    public function kategoriDokumenEks_destroy($id) {
        DB::table('kategori_berkas_eks')->where('id', $id)->delete();
        return redirect()->route('admin.dok_eksternal.index')->with('success', 'Kategori dokumen eksternal berhasil dihapus.');
    }
}
