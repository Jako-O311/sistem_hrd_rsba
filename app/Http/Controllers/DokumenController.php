<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DokumenController extends Controller
{
    // menampilkan data dokumen RS
    public function dokumenRS_index() {
        $dokumen_rs = DB::table('dokumen_rs')->get();
        return view('dokumen.dokumen_rs.index', compact('dokumen_rs'));
    }
    // menambah data dokumen RS
    public function dokumenRS_create() {
        return view('dokumen.dokumen_rs.create');
    }
    public function dokumenRS_store(Request $request) {
        //validasi data
        $request->validate([
            'nama' => 'required',
            'tgl_mou' => 'required',
            'url_berkas' => 'max:2048',
        ]);
        // simpan data berkas ke database
        DB::table('dokumen_rs')->insert([
            'nama' => $request->nama,
            'tgl_mou' => $request->tgl_mou,
            'url_berkas' => $request->url_berkas,
        ]);
        return redirect()->route('dokumen_rs.index')->with('success', 'Berkas Dokumen RS berhasil dimasukan');
    }
    // update data dokumen RS
    public function dokumenRS_edit($id) {
        $dokumen_rs = DB::table('dokumen_rs')->where('id', $id)->first();
        // return view('dok')
    }
    public function dokumenRS_update(Request $request, $id) {
        // validasi data
        $request->validate([
            'nama' => 'required',
            'tgl_mou' => 'required',
            'url_berkas' => 'max:2048',
        ]);
        // update data ke database
        DB::table('dokumen_rs')->where('id', $id)->update([
            'nama' => $request->nama,
            'tgl_mou' => $request->tgl_mou,
            'url_berkas' => $request->url_berkas,
        ]);
        return redirect()->route('dokumen_rs.index')->with('success', 'Berkas Dokumen RS berhasil diupdate');
    }
    // hapus dokumen RS
    public function dokumenRS_destroy($id) {
        DB::table('dokumen_rs')->where('id', $id)->delete();
        return redirect()->route('dokumen_rs.index')->with('success', 'Berkas Dokumen RS berhasil dihapus');
    }
}
