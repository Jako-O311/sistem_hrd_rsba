<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlatMedisController extends Controller
{
    // menampilkan data alat medis
    public function alatMedis_index() {
        // $alat_medis = DB::table('alat_medis')->get();
        $alat_medis = DB::table('alat_medis')->join('kategori_ruang', 'alat_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->get();
        // $alat_medis = DB::table('alat_medis')->paginate(10);
        return view('alat_medis.index', compact('alat_medis'));
    }
    // menampilkan form tambah data alat medis
    public function alatMedis_create() {
        $list_ruang = DB::table('kategori_ruang')->get();
        return view('alat_medis.create', compact('list_ruang'));
    }
    // menyimpan data alat medis
    public function alatMedis_store(Request $request) {
        // validasi data
        $request->validate([
            'no_alat' => 'required',
            'nama' => 'required',
            'merk' => 'required',
            'tgl_pengadaan' => 'required',
            'kalibrasi' => 'required',
            'kondisi' => 'required',
            'id_ruang' => 'required',
        ]);
        // menyimpan data ke database
        DB::table('alat_medis')->insert([
            'no_alat' => $request->no_alat,
            'nama' => $request->nama,
            'merk' => $request->merk,
            'tgl_pengadaan' => $request->tgl_pengadaan,
            'kalibrasi' => $request->kalibrasi,
            'kondisi' => $request->kondisi,
            'id_ruang' => $request->id_ruang,
        ]);
        return redirect()->route('alat_medis.index')->with('success', 'Data alat medis berhasil ditambahkan.');
    }
    // menampilkan form edit data alat medis
    public function alatMedis_edit($id) {
        $alat_medis = DB::table('alat_medis')->where('id', $id)->first();
        $list_ruang = DB::table('kategori_ruang')->get();
        return view('alat_medis.edit', compact('alat_medis', 'list_ruang'));
    }
    // mengupdate data alat medis
    public function alatMedis_update(Request $request, $id) {
        // validasi data
        $request->validate([
            'no_alat' => 'required',
            'nama' => 'required',
            'merk' => 'required',
            'tgl_pengadaan' => 'required',
            'kalibrasi' => 'required',
            'kondisi' => 'required',
            'id_ruang' => 'required',
        ]);
        // mengupdate data ke database
        DB::table('alat_medis')->where('id', $id)->update([
            'no_alat' => $request->no_alat,
            'nama' => $request->nama,
            'merk' => $request->merk,
            'tgl_pengadaan' => $request->tgl_pengadaan,
            'kalibrasi' => $request->kalibrasi,
            'kondisi' => $request->kondisi,
            'id_ruang' => $request->id_ruang,
        ]);
        return redirect()->route('alat_medis.index')->with('success', 'Data alat medis berhasil diupdate.');
    }
    // menghapus data alat medis
    public function alatMedis_destroy($id) {
        DB::table('alat_medis')->where('id', $id)->delete();
        return redirect()->route('alat_medis.index')->with('success', 'Data alat medis berhasil dihapus.');
    }

    // menampilkan data alat non-medis
    public function alatNonMedis_index() {
        // $alat_non_medis = DB::table('alat_non_medis')->get();
        // $alat_non_medis = DB::table('alat_non_medis')->paginate(10);
        $alat_non_medis = DB::table('alat_non_medis')->join('kategori_ruang', 'alat_non_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_non_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->get();
        return view('alat_non_medis.index', compact('alat_non_medis'));
    }
    // menampilkan form tambah data alat non-medis
    public function alatNonMedis_create() {
        $list_ruang = DB::table('kategori_ruang')->get();
        return view('alat_non_medis.create', compact('list_ruang'));
    }
    // menyimpan data alat non-medis
    public function alatNonMedis_store(Request $request) {
        // validasi data
        $request->validate([
            'no_alat' => 'required',
            'nama' => 'required',
            'merk' => 'required',
            'tgl_pengadaan' => 'required',
            'kondisi' => 'required',
            'id_ruang' => 'required',
        ]);
        // menyimpan data ke database
        DB::table('alat_non_medis')->insert([
            'no_alat' => $request->no_alat,
            'nama' => $request->nama,
            'merk' => $request->merk,
            'tgl_pengadaan' => $request->tgl_pengadaan,
            'kondisi' => $request->kondisi,
            'id_ruang' => $request->id_ruang,
        ]);
        return redirect()->route('alat_non_medis.index')->with('success', 'Data alat non-medis berhasil ditambahkan.');
    }
    // menampilkan form edit data alat non-medis
    public function alatNonMedis_edit($id) {
        $alat_non_medis = DB::table('alat_non_medis')->where('id', $id)->first();
        $list_ruang = DB::table('kategori_ruang')->get();
        return view('alat_non_medis.edit', compact('alat_non_medis', 'list_ruang'));
    }
    // mengupdate data alat non-medis
    public function alatNonMedis_update(Request $request, $id) {
        // validasi data
        $request->validate([
            'no_alat' => 'required',
            'nama' => 'required',
            'merk' => 'required',
            'tgl_pengadaan' => 'required',
            'kondisi' => 'required',
            'id_ruang' => 'required',
        ]);
        // mengupdate data ke database
        DB::table('alat_non_medis')->where('id', $id)->update([
            'no_alat' => $request->no_alat,
            'nama' => $request->nama,
            'merk' => $request->merk,
            'tgl_pengadaan' => $request->tgl_pengadaan,
            'kondisi' => $request->kondisi,
            'id_ruang' => $request->id_ruang,
        ]);
        return redirect()->route('alat_non_medis.index')->with('success', 'Data alat non-medis berhasil diupdate.');
    }
    // menghapus data alat non-medis
    public function alatNonMedis_destroy($id) {
        DB::table('alat_non_medis')->where('id', $id)->delete();
        return redirect()->route('alat_non_medis.index')->with('success', 'Data alat non-medis berhasil dihapus.');
    }

    // menampilkan data alat medis per ruangan
    public function alatMedis_index_Pendaftaran() {
        // $alat_medis = DB::table('alat_medis')->get();
        $alat_medis = DB::table('alat_medis')->join('kategori_ruang', 'alat_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Pendaftaran')
        ->get();
        // $alat_medis = DB::table('alat_medis')->paginate(10);
        return view('alat_medis.ruang.01_pendaftaran', compact('alat_medis'));
    }
    public function alatMedis_index_Farmasi() {
        // $alat_medis = DB::table('alat_medis')->get();
        $alat_medis = DB::table('alat_medis')->join('kategori_ruang', 'alat_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Farmasi')
        ->get();
        // $alat_medis = DB::table('alat_medis')->paginate(10);
        return view('alat_medis.ruang.02_farmasi', compact('alat_medis'));
    }
    public function alatMedis_index_IGD() {
        // $alat_medis = DB::table('alat_medis')->get();
        $alat_medis = DB::table('alat_medis')->join('kategori_ruang', 'alat_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'IGD')
        ->get();
        // $alat_medis = DB::table('alat_medis')->paginate(10);
        return view('alat_medis.ruang.03_igd', compact('alat_medis'));
    }
    public function alatMedis_index_IKO() {
        // $alat_medis = DB::table('alat_medis')->get();
        $alat_medis = DB::table('alat_medis')->join('kategori_ruang', 'alat_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'IKO')
        ->get();
        // $alat_medis = DB::table('alat_medis')->paginate(10);
        return view('alat_medis.ruang.04_iko', compact('alat_medis'));
    }
    public function alatMedis_index_Kantor() {
        // $alat_medis = DB::table('alat_medis')->get();
        $alat_medis = DB::table('alat_medis')->join('kategori_ruang', 'alat_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Kantor')
        ->get();
        // $alat_medis = DB::table('alat_medis')->paginate(10);
        return view('alat_medis.ruang.05_kantor', compact('alat_medis'));
    }
    public function alatMedis_index_Kelas_1_VIP() {
        $alat_medis = DB::table('alat_medis')->join('kategori_ruang', 'alat_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Kelas 1 & VIP')
        ->get();
        return view('alat_medis.ruang.06_kelas_1_vip', compact('alat_medis'));
    }
    public function alatMedis_index_Kelas_2_3() {
        $alat_medis = DB::table('alat_medis')->join('kategori_ruang', 'alat_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Kelas 2 & 3')
        ->get();
        return view('alat_medis.ruang.07_kelas_2_3', compact('alat_medis'));
    }
    public function alatMedis_index_Nakes_Lain() {
        $alat_medis = DB::table('alat_medis')->join('kategori_ruang', 'alat_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Nakes Lain')
        ->get();
        return view('alat_medis.ruang.08_nakes_lain', compact('alat_medis'));
    }
    public function alatMedis_index_Kasir() {
        $alat_medis = DB::table('alat_medis')->join('kategori_ruang', 'alat_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Kasir')
        ->get();
        return view('alat_medis.ruang.09_kasir', compact('alat_medis'));
    }
    public function alatMedis_index_Laboratorium() {
        $alat_medis = DB::table('alat_medis')->join('kategori_ruang', 'alat_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Laboratorium')
        ->get();
        return view('alat_medis.ruang.10_laboratorium', compact('alat_medis'));
    }
    public function alatMedis_index_Poli() {
        $alat_medis = DB::table('alat_medis')->join('kategori_ruang', 'alat_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Poli')
        ->get();
        return view('alat_medis.ruang.11_poli', compact('alat_medis'));
    }
    public function alatMedis_index_ICU() {
        $alat_medis = DB::table('alat_medis')->join('kategori_ruang', 'alat_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'ICU')
        ->get();
        return view('alat_medis.ruang.12_icu', compact('alat_medis'));
    }
    public function alatMedis_index_VK() {
        $alat_medis = DB::table('alat_medis')->join('kategori_ruang', 'alat_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'VK')
        ->get();
        return view('alat_medis.ruang.13_vk', compact('alat_medis'));
    }
    public function alatMedis_index_SDM() {
        $alat_medis = DB::table('alat_medis')->join('kategori_ruang', 'alat_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'SDM')
        ->get();
        return view('alat_medis.ruang.14_sdm', compact('alat_medis'));
    }

    // menampilkan data alat non medis per ruangan
    public function alatNonMedis_index_Pendaftaran() {
        $alat_non_medis = DB::table('alat_non_medis')->join('kategori_ruang', 'alat_non_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_non_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Pendaftaran')
        ->get();
        return view('alat_non_medis.ruang.01_pendaftaran', compact('alat_non_medis'));
    }
    public function alatNonMedis_index_Farmasi() {
        $alat_non_medis = DB::table('alat_non_medis')->join('kategori_ruang', 'alat_non_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_non_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Farmasi')
        ->get();
        return view('alat_non_medis.ruang.02_farmasi', compact('alat_non_medis'));
    }
    public function alatNonMedis_index_IGD() {
        $alat_non_medis = DB::table('alat_non_medis')->join('kategori_ruang', 'alat_non_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_non_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'IGD')
        ->get();
        return view('alat_non_medis.ruang.03_igd', compact('alat_non_medis'));
    }
    public function alatNonMedis_index_IKO() {
        $alat_non_medis = DB::table('alat_non_medis')->join('kategori_ruang', 'alat_non_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_non_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'IKO')
        ->get();
        return view('alat_non_medis.ruang.04_iko', compact('alat_non_medis'));
    }
    public function alatNonMedis_index_Kantor() {
        $alat_non_medis = DB::table('alat_non_medis')->join('kategori_ruang', 'alat_non_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_non_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Kantor')
        ->get();
        return view('alat_non_medis.ruang.05_kantor', compact('alat_non_medis'));
    }
    public function alatNonMedis_index_Kelas_1_VIP() {
        $alat_non_medis = DB::table('alat_non_medis')->join('kategori_ruang', 'alat_non_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_non_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Kelas 1 & VIP')
        ->get();
        return view('alat_non_medis.ruang.06_kelas_1_vip', compact('alat_non_medis'));
    }
    public function alatNonMedis_index_Kelas_2_3() {
        $alat_non_medis = DB::table('alat_non_medis')->join('kategori_ruang', 'alat_non_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_non_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Kelas 2 & 3')
        ->get();
        return view('alat_non_medis.ruang.07_kelas_2_3', compact('alat_non_medis'));
    }
    public function alatNonMedis_index_Nakes_Lain() {
        $alat_non_medis = DB::table('alat_non_medis')->join('kategori_ruang', 'alat_non_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_non_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Nakes Lain')
        ->get();
        return view('alat_non_medis.ruang.08_nakes_lain', compact('alat_non_medis'));
    }
    public function alatNonMedis_index_Kasir() {
        $alat_non_medis = DB::table('alat_non_medis')->join('kategori_ruang', 'alat_non_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_non_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Kasir')
        ->get();
        return view('alat_non_medis.ruang.09_kasir', compact('alat_non_medis'));
    }
    public function alatNonMedis_index_Laboratorium() {
        $alat_non_medis = DB::table('alat_non_medis')->join('kategori_ruang', 'alat_non_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_non_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Laboratorium')
        ->get();
        return view('alat_non_medis.ruang.10_laboratorium', compact('alat_non_medis'));
    }
    public function alatNonMedis_index_Poli() {
        $alat_non_medis = DB::table('alat_non_medis')->join('kategori_ruang', 'alat_non_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_non_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'Poli')
        ->get();
        return view('alat_non_medis.ruang.11_poli', compact('alat_non_medis'));
    }
    public function alatNonMedis_index_ICU() {
        $alat_non_medis = DB::table('alat_non_medis')->join('kategori_ruang', 'alat_non_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_non_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'ICU')
        ->get();
        return view('alat_non_medis.ruang.12_icu', compact('alat_non_medis'));
    }
    public function alatNonMedis_index_VK() {
        $alat_non_medis = DB::table('alat_non_medis')->join('kategori_ruang', 'alat_non_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_non_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'VK')
        ->get();
        return view('alat_non_medis.ruang.13_vk', compact('alat_non_medis'));
    }
    public function alatNonMedis_index_SDM() {
        $alat_non_medis = DB::table('alat_non_medis')->join('kategori_ruang', 'alat_non_medis.id_ruang', '=', 'kategori_ruang.id')
        ->select('alat_non_medis.*', 'kategori_ruang.nama_ruang as ruang')
        ->where('nama_ruang', 'SDM')
        ->get();
        return view('alat_non_medis.ruang.14_sdm', compact('alat_non_medis'));
    }
}
