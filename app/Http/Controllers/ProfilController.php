<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
// use App\Pegawai;

class ProfilController extends Controller
{
    // ambil/menampilkan data pegawai
    public function profilpegawai_ambil() {
        $profil = DB::table('pegawai')->get();
        // dd($profil);
        // return view('profil_pegawai', compact('profil'));
        return view('profil.index', compact('profil'));
    }
    // cek data pegawai individu
    public function profilpegawai_cek($nrp) {
        $profil = DB::table('pegawai')->where('nrp', $nrp)->first();
        // dd($profil);
        return view('profil_pegawai_cek', compact('profil'));
    }

    // masuk halaman tambah data pegawai
    // public function profilpegawai_create() {
    //     return view('profil_pegawai_create');
    // }
    public function profilpegawai_create() {
        return view('profil.create');
    }
    // simpan data pegawai baru
    public function profilpegawai_store(Request $request) {
        // validasi data
        // $validate = $request->validate([
        $request->validate([
            'nama_lengkap' => 'required',
            'nrp' => 'required|unique:pegawai,nrp',
            'tgl_kontrak_awal' => 'required|date',
            'tgl_kontrak_akhir' => 'required|date|after_or_equal:tgl_kontrak_awal',
            'status_aktif' => 'required|in:1,0',
            'id_otoritas' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'nomor_hp' => 'required|unique:pegawai,nomor_hp',
            'email' => 'required|email|unique:pegawai,email',
            'alamat' => 'required',

            'username' => 'required|unique:pegawai,username',
            'password' => 'required',

            // 'cu' => 'required',
            // 'kontrak_kerja' => 'required',
            // 'sertifikat' => 'required',
            // 'surat_keputusan' => 'required',
            // 'sip' => 'required',
            // 'str' => 'required',
        ]);

        // simpan data ke database
        DB::table('pegawai')->insert([
            'nama_lengkap' => $request->nama_lengkap,
            'nrp' => $request->nrp,
            'tgl_kontrak_awal' => $request->tgl_kontrak_awal,
            'tgl_kontrak_akhir' => $request->tgl_kontrak_akhir,
            'status_aktif' => $request->status_aktif,
            'id_otoritas' => $request->id_otoritas,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nomor_hp' => $request->nomor_hp,
            'email' => $request->email,
            'alamat' => $request->alamat,

            'username' => $request->username,
            'password' => bcrypt($request->password),

            'cu' => $request->cu,
            'kontrak_kerja' => $request->kontrak_kerja,
            'sertifikat' => $request->sertifikat,
            'surat_keputusan' => $request->surat_keputusan,
            'sip' => $request->sip,
            'str' => $request->str,
        ]);

        return redirect()->route('profil.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    // masuk/menampilkan halaman edit data pegawai
    public function profilpegawai_edit($nrp) {
        $profil = DB::table('pegawai')->where('nrp', $nrp)->first();
        return view('profil_pegawai_edit', compact('profil'));
    }
    // merubah data pegawai
    public function profilpegawai_update(Request $request, $nrp) {
        $request->validate([
            'nama_lengkap' => 'required',
            'tgl_kontrak_awal' => 'required|date',
            'tgl_kontrak_akhir' => 'required|date|after_or_equal:tgl_kontrak_awal',
            'status_aktif' => 'required|in:1,0',
            'id_otoritas' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'nomor_hp' => 'required|unique:pegawai,nomor_hp,' . $nrp . ',nrp',
            'email' => 'required|email|unique:pegawai,email,' . $nrp . ',nrp',
            'alamat' => 'required',

            // 'username' => 'required|unique:pegawai,username,' . $nrp . ',nrp',
            // 'password' => 'nullable|confirmed',

            'cu' => 'required',
            'kontrak_kerja' => 'required',
            'sertifikat' => 'required',
            'surat_keputusan' => 'required',
            'sip' => 'required',
            'str' => 'required',
        ]);
        DB::table('pegawai')->where('nrp', $nrp)->update([
            'nama_lengkap' => $request->nama_lengkap,
            'tgl_kontrak_awal' => $request->tgl_kontrak_awal,
            'tgl_kontrak_akhir' => $request->tgl_kontrak_akhir,
            'status_aktif' => $request->status_aktif,
            'id_otoritas' => $request->id_otoritas,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nomor_hp' => $request->nomor_hp,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'cu' => $request->cu,
            'kontrak_kerja' => $request->kontrak_kerja,
            'sertifikat' => $request->sertifikat,
            'surat_keputusan' => $request->surat_keputusan,
            'sip' => $request->sip,
            'str' => $request->str,
        ]);
        return redirect()->route('r_profil_pegawai')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    // menghapus data pegawai
    public function profilpegawai_delete($nrp) {
        DB::table('pegawai')->where('nrp', $nrp)->delete();
        return redirect()->route('r_profil_pegawai')->with('success', 'Data pegawai berhasil dihapus.');
    }
}
