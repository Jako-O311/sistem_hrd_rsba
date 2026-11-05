<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpWord\IOFactory;

// use App\Pegawai;

class ProfilController extends Controller
{
    // ambil/menampilkan data pegawai
    public function profilPegawai_ambil() {
        $profil = DB::table('pegawai')->get();
        // $profil = DB::table('pegawai')->paginate(10);
        // dd($profil);
        $kontrakHabis = DB::table('pegawai')->where('tgl_kontrak_akhir', '<=', Carbon::now())->get();
        $kontrakAkanHabis = DB::table('pegawai')->whereBetween('tgl_kontrak_akhir', [Carbon::now(), Carbon::now()->addDays(30)])->get();
        // return view('profil_pegawai', compact('profil'));
        return view('profil.index', compact('profil', 'kontrakHabis', 'kontrakAkanHabis'));
    }
    // menampilkan data pegawai status aktif
    public function profilPegawai_ambil_aktif() {
        $profil = DB::table('pegawai')->where('status_aktif', '=', 1)->get();
        // dd($profil);
        $kontrakHabis = DB::table('pegawai')->where('tgl_kontrak_akhir', '<=', Carbon::now())->get();
        $kontrakAkanHabis = DB::table('pegawai')->whereBetween('tgl_kontrak_akhir', [Carbon::now(), Carbon::now()->addDays(30)])->get();
        return view('profil.index', compact('profil', 'kontrakHabis', 'kontrakAkanHabis'));
    }
    // menampilkan data pegawai status tidak aktif
    public function profilPegawai_ambil_tidak_aktif() {
        $profil = DB::table('pegawai')->where('status_aktif', '=', 0)->get();
        $kontrakHabis = DB::table('pegawai')->where('tgl_kontrak_akhir', '<=', Carbon::now())->get();
        $kontrakAkanHabis = DB::table('pegawai')->whereBetween('tgl_kontrak_akhir', [Carbon::now(), Carbon::now()->addDays(30)])->get();
        return view('profil.index_0', compact('profil', 'kontrakHabis', 'kontrakAkanHabis'));
    }
    // cek data pegawai individu
    public function profilPegawai_cek($nrp) {
        // $profil = DB::table('pegawai')->where('nrp', $nrp)->first();
        $profil = DB::table('pegawai')->join('otoritas', 'pegawai.id_otoritas', '=', 'otoritas.id')
        ->select('pegawai.*', 'otoritas.nama_otoritas as otoritas')
        ->where('nrp', $nrp)->first();
        // dd($profil);
        // return view('profil_pegawai_cek', compact('profil'));
        return view('profil.check', compact('profil'));
    }

    // masuk halaman tambah data pegawai
    public function profilPegawai_create() {
        // return view('profil_pegawai_create');
        $oto = Auth::guard('pegawai')->user()->id_otoritas;
        // dd($oto);
        if ($oto == 2) {
            $list_otoritas = DB::table('otoritas')->whereNotIn('id', [1])->orderby('id', 'DESC')->get();
            // dd($list_otoritas);
        } else {
            $list_otoritas = DB::table('otoritas')->orderby('id', 'DESC')->get();
        }
        return view('profil.create', compact('list_otoritas'));
    }
    // simpan data pegawai baru
    public function profilPegawai_store(Request $request) {
        $foto = "";
        $cu = ""; // bugfix dengan memberi variabel awal
        $kontrakKerja = "";
        $sertifikat = "";
        $suratKeputusan = "";
        $sip = "";
        $str = "";
        $dokumen_lain = "";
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
            'alamat' => 'required',
            'foto' => 'max:10240',

            'cu' => 'max:10240', // Maksimal ukuran file 2MB
            'kontrak_kerja' => 'max:10240',
            'sertifikat' => 'max:10240',
            'surat_keputusan' => 'max:10240',
            'sip' => 'max:10240',
            'str' => 'max:10240',
            'dokumen_lain' => 'max:10240',
        ]);
        // upload file
        if ($fileFoto = $request->file('foto')) {
            $destinasiFileFoto = 'uploads/foto/'; // path tujuan penyimpanan file
            $namaFileFoto = date('YmdHis') . '_' . $fileFoto->getClientOriginalName();
            $fileFoto->move($destinasiFileFoto, $namaFileFoto);
            $foto = $namaFileFoto; //save image
        }
        if ($file1 = $request->file('cu')) {
            // dd($file1, 1);
            $destinasiFile1 = 'uploads/cu/'; // path tujuan penyimpanan file
            $namaFile1 = date('YmdHis') . '_' . $file1->getClientOriginalName();
            $file1->move($destinasiFile1, $namaFile1);
            $cu = $namaFile1; //save image
            // update path file ke database
            // DB::table('pegawai')->where('nrp', $request->nrp)->update(['cu' => $destinasiFile1 . $namaFile1]);
        }
        // dd($request->file('cu'));
        if ($file2 = $request->file('kontrak_kerja')) {
            $destinasiFile2 = 'uploads/kontrak_kerja/';
            $namaFile2 = date('YmdHis') . '_' . $file2->getClientOriginalName();
            $file2->move($destinasiFile2, $namaFile2);
            $kontrakKerja = $namaFile2; //save image
        }
        if ($file3 = $request->file('sertifikat')) {
            $destinasiFile3 = 'uploads/sertifikat/';
            $namaFile3 = date('YmdHis') . '_' . $file3->getClientOriginalName();
            $file3->move($destinasiFile3, $namaFile3);
            $sertifikat = $namaFile3; //save image
        }
        if ($file4 = $request->file('surat_keputusan')) {
            $destinasiFile4 = 'uploads/surat_keputusan/';
            $namaFile4 = date('YmdHis') . '_' . $file4->getClientOriginalName();
            $file4->move($destinasiFile4, $namaFile4);
            $suratKeputusan = $namaFile4; //save image
        }
        if ($file5 = $request->file('sip')) {
            $destinasiFile5 = 'uploads/sip/';
            $namaFile5 = date('YmdHis') . '_' . $file5->getClientOriginalName();
            $file5->move($destinasiFile5, $namaFile5);
            $sip = $namaFile5; //save image
        }
        if ($file6 = $request->file('str')) {
            $destinasiFile6 = 'uploads/str/';
            $namaFile6 = date('YmdHis') . '_' . $file6->getClientOriginalName();
            $file6->move($destinasiFile6, $namaFile6);
            $str = $namaFile6; //save image
        }
        if ($file_lain = $request->file('dokumen_lain')) {
            $destinasiFile_lain = 'uploads/dokumen_lain/';
            $namaFile_lain = date('YmdHis') . '_' . $file_lain->getClientOriginalName();
            $file_lain->move($destinasiFile_lain, $namaFile_lain);
            $dokumen_lain = $namaFile_lain; //save image
        }
        // dd($request->all(), $cu, $kontrakKerja, $sertifikat, $suratKeputusan, $sip, $str);

        // simpan data ke database
        DB::table('pegawai')->insert([
            'nama_lengkap' => $request->nama_lengkap,
            'nrp' => $request->nrp,
            'tgl_kontrak_awal' => $request->tgl_kontrak_awal,
            'tgl_kontrak_akhir' => $request->tgl_kontrak_akhir,
            'status_aktif' => $request->status_aktif,
            'id_otoritas' => $request->id_otoritas,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nomor_hp' => $request->nomor_hp ?? '',
            'email' => $request->email ?? '',
            'alamat' => $request->alamat ?? '',
            'foto' => $foto ?? null,

            'username' => $request->nrp,
            'password' => bcrypt($request->nrp),

            'cu' => $cu ?? null,
            'kontrak_kerja' => $kontrakKerja ?? null,
            'sertifikat' => $sertifikat ?? null,
            'surat_keputusan' => $suratKeputusan ?? null,
            'sip' => $sip ?? null,
            'str' => $str ?? null,
            'dokumen_lain' => $dokumen_lain ?? null,
        ]);

        // $file1 = $request->file('cu');
        // $namaFile1 = time() . '_' . $file1->getClientOriginalName();
        // $file1->move(public_path('uploads'), $namaFile1);
        // $file2 = $request->file('kontrak_kerja');
        // $namaFile2 = time() . '_' . $file2->getClientOriginalName();
        // $file2->move(public_path('uploads'), $namaFile2);
        // $file3 = $request->file('sertifikat');
        // $namaFile3 = time() . '_' . $file3->getClientOriginalName();
        // $file3->move(public_path('uploads'), $namaFile3);
        // $file4 = $request->file('surat_keputusan');
        // $namaFile4 = time() . '_' . $file4->getClientOriginalName();
        // $file4->move(public_path('uploads'), $namaFile4);
        // $file5 = $request->file('sip');
        // $namaFile5 = time() . '_' . $file5->getClientOriginalName();
        // $file5->move(public_path('uploads'), $namaFile5);
        // $file6 = $request->file('str');
        // $namaFile6 = time() . '_' . $file6->getClientOriginalName();
        // $file6->move(public_path('uploads'), $namaFile6);
        // if ($request->hasFile('cu')) {
        //     $cuPath = $request->file('cu')->store('uploads', 'public');
        //     DB::table('pegawai')->where('nrp', $request->nrp)->update(['cu' => $cuPath]);
        // }
        // if ($request->hasFile('kontrak_kerja')) {
        //     $kontrakKerjaPath = $request->file('kontrak_kerja')->store('uploads', 'public');
        //     DB::table('pegawai')->where('nrp', $request->nrp)->update(['kontrak_kerja' => $kontrakKerjaPath]);
        // }
        // if ($request->hasFile('sertifikat')) {
        //     $sertifikatPath = $request->file('sertifikat')->store('uploads', 'public');
        //     DB::table('pegawai')->where('nrp', $request->nrp)->update(['sertifikat' => $sertifikatPath]);
        // }
        // if ($request->hasFile('surat_keputusan')) {
        //     $suratKeputusanPath = $request->file('surat_keputusan')->store('uploads', 'public');
        //     DB::table('pegawai')->where('nrp', $request->nrp)->update(['surat_keputusan' => $suratKeputusanPath]);
        // }
        // if ($request->hasFile('sip')) {
        //     $sipPath = $request->file('sip')->store('uploads', 'public');
        //     DB::table('pegawai')->where('nrp', $request->nrp)->update(['sip' => $sipPath]);
        // }
        // if ($request->hasFile('str')) {
        //     $strPath = $request->file('str')->store('uploads', 'public');
        //     DB::table('pegawai')->where('nrp', $request->nrp)->update(['str' => $strPath]);
        // }

        // return redirect()->route('r_profil_pegawai')->with('success', 'Data pegawai berhasil ditambahkan.');
        return redirect()->route('profil.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    // masuk/menampilkan halaman edit data pegawai
    public function profilPegawai_edit($nrp) {
        $profil = DB::table('pegawai')->where('nrp', $nrp)->first();
        $oto = Auth::guard('pegawai')->user()->id_otoritas;
        if ($oto == 2) {
            $list_otoritas = DB::table('otoritas')->whereNotIn('id', [1])->orderby('id', 'DESC')->get();
        } else {
            $list_otoritas = DB::table('otoritas')->orderby('id', 'DESC')->get();
        }
        // $list_otoritas = DB::table('otoritas')->get();
        // return view('profil_pegawai_edit', compact('profil'));
        return view('profil.edit', compact('profil', 'list_otoritas'));
    }
    // merubah data - masih perlu perbaikan pada bagian upload file agar file yang sudah ada tidak kosong saat update
    public function profilPegawai_update(Request $request, $nrp) {
        // dd($request->all(), $nrp);
        $request->validate([
            'nama_lengkap' => 'required',
            'tgl_kontrak_awal' => 'required|date',
            'tgl_kontrak_akhir' => 'required|date|after_or_equal:tgl_kontrak_awal',
            'status_aktif' => 'required|in:1,0',
            'id_otoritas' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            //'nomor_hp' => 'required',
            //'email' => 'required',
            //'alamat' => 'required',
            'foto' => 'nullable|max:10240',

            // 'username' => 'required|unique:pegawai,username,' . $nrp . ',nrp',
            // 'password' => 'required',

            'cu' => 'nullable|max:10240', // Maksimal ukuran file 2MB
            'kontrak_kerja' => 'nullable|max:10240',
            'sertifikat' => 'nullable|max:10240',
            'surat_keputusan' => 'nullable|max:10240',
            'sip' => 'nullable|max:10240',
            'str' => 'nullable|max:10240',
            'dokumen_lain' => 'nullable|max:10240',
        ]);
        $dataLama = DB::table('pegawai')->where('nrp', $nrp)->first(); // masih perlu perbaikan
        // $dataLama = DB::table('pegawai')->select(
        //     'nama_lengkap',
        //     'tgl_kontrak_awal',
        //     'tgl_kontrak_akhir',
        //     'status_aktif',
        //     'id_otoritas',
        //     'jenis_kelamin',
        //     'nomor_hp',
        //     'email',
        //     'alamat',
        //     'cu', // Maksimal ukuran file 2MB
        //     'kontrak_kerja',
        //     'sertifikat',
        //     'surat_keputusan',
        //     'sip',
        //     'str',
        // )->where('nrp', $nrp)->first(); // masih perlu perbaikan
        $dataBaru = [
            'nama_lengkap' => $request->nama_lengkap,
            'tgl_kontrak_awal' => $request->tgl_kontrak_awal,
            'tgl_kontrak_akhir' => $request->tgl_kontrak_akhir,
            'status_aktif' => $request->status_aktif,
            'id_otoritas' => $request->id_otoritas,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nomor_hp' => $request->nomor_hp ?? '',
            'email' => $request->email ?? '',
            'alamat' => $request->alamat ?? '',

            // 'username' => $request->username,
            // 'password' => bcrypt($request->password),
        ];
        // logika upload berkas untuk update data
        if ($request->hasFile('foto')) {
            // path file tersimpan
            $filePath_foto = public_path('uploads/foto/' . $dataLama->foto);
            // hapus file lama
            if ($dataLama->foto && file_exists($filePath_foto)) {
                unlink($filePath_foto); // Hapus file lama jika ada
            }
            $file_foto = $request->file('foto');
            $destinasiFile_foto = 'uploads/foto/'; // path tujuan penyimpanan file
            $namaFile_foto = date('YmdHis') . '_' . $file_foto->getClientOriginalName();
            $file_foto->move($destinasiFile_foto, $namaFile_foto);
            $dataBaru['foto'] = $namaFile_foto; //save image
        }
        if ($request->hasFile('cu')) {
            // path file tersimpan
            $filePath_cu = public_path('uploads/cu/' . $dataLama->cu);
            // hapus file lama
            if ($dataLama->cu && file_exists($filePath_cu)) {
                unlink($filePath_cu); // Hapus file lama jika ada
            }
            $file_cu = $request->file('cu');
            $destinasiFile_cu = 'uploads/cu/'; // path tujuan penyimpanan file
            $namaFile_cu = date('YmdHis') . '_' . $file_cu->getClientOriginalName();
            $file_cu->move($destinasiFile_cu, $namaFile_cu);
            $dataBaru['cu'] = $namaFile_cu; //save image
        }
        if ($request->hasFile('kontrak_kerja')) {
            $filePath_kontrakKerja = public_path('uploads/kontrak_kerja/' . $dataLama->kontrak_kerja);
            if ($dataLama->kontrak_kerja && file_exists($filePath_kontrakKerja)) {
                unlink($filePath_kontrakKerja); // Hapus file lama jika ada
            }
            $file_kontrakKerja = $request->file('kontrak_kerja');
            $destinasiFile_kontrakKerja = 'uploads/kontrak_kerja/';
            $namaFile_kontrakKerja = date('YmdHis') . '_' . $file_kontrakKerja->getClientOriginalName();
            $file_kontrakKerja->move($destinasiFile_kontrakKerja, $namaFile_kontrakKerja);
            $dataBaru['kontrak_kerja'] = $namaFile_kontrakKerja; //save image
        }
        if ($request->hasFile('sertifikat')) {
            $filePath_sertifikat = public_path('uploads/sertifikat/' . $request->sertifikat);
            if ($dataLama->sertifikat && file_exists($filePath_sertifikat)) {
                unlink($filePath_sertifikat); // Hapus file lama jika ada
            }
            $file_sertifikat = $request->file('sertifikat');
            $destinasiFile_sertifikat = 'uploads/sertifikat/';
            $namaFile_sertifikat = date('YmdHis') . '_' . $file_sertifikat->getClientOriginalName();
            $file_sertifikat->move($destinasiFile_sertifikat, $namaFile_sertifikat);
            $dataBaru['sertifikat'] = $namaFile_sertifikat; //save image
        }
        if ($request->hasFile('surat_keputusan')) {
            $file4Path = public_path('uploads/surat_keputusan/' . $request->surat_keputusan);
            if ($dataLama->surat_keputusan && file_exists($file4Path)) {
                unlink($file4Path); // Hapus file lama jika ada
            }
            $file4 = $request->file('surat_keputusan');
            $destinasiFile4 = 'uploads/surat_keputusan/';
            $namaFile4 = date('YmdHis') . '_' . $file4->getClientOriginalName();
            $file4->move($destinasiFile4, $namaFile4);
            $dataBaru['surat_keputusan'] = $namaFile4; //save image
        }
        if ($request->hasFile('sip')) {
            $file5Path = public_path('uploads/sip/' . $request->sip);
            if ($dataLama->sip && file_exists($file5Path)) {
                unlink($file5Path); // Hapus file lama jika ada
            }
            $file5 = $request->file('sip');
            $destinasiFile5 = 'uploads/sip/';
            $namaFile5 = date('YmdHis') . '_' . $file5->getClientOriginalName();
            $file5->move($destinasiFile5, $namaFile5);
            $dataBaru['sip'] = $namaFile5; //save image
        }
        if ($request->file('str')) {
            $file6Path = public_path('uploads/str/' . $request->str);
            if (file_exists($file6Path)) {
                unlink($file6Path); // Hapus file lama jika ada
            }
            $file6 = $request->file('str');
            $destinasiFile6 = 'uploads/str/';
            $namaFile6 = date('YmdHis') . '_' . $file6->getClientOriginalName();
            $file6->move($destinasiFile6, $namaFile6);
            $dataBaru['str'] = $namaFile6; //save image
        }
        if ($request->file('dokumen_lain')) {
            $file7Path = public_path('uploads/dokumen_lain/' . $request->dokumen_lain);
            if (file_exists($file7Path)) {
                unlink($file7Path); // Hapus file lama jika ada
            }
            $file7 = $request->file('dokumen_lain');
            $destinasiFile7 = 'uploads/dokumen_lain/';
            $namaFile7 = date('YmdHis') . '_' . $file7->getClientOriginalName();
            $file7->move($destinasiFile7, $namaFile7);
            $dataBaru['dokumen_lain'] = $namaFile7; //save image
        }
        DB::table('pegawai')->where('nrp', $nrp)->update($dataBaru);
        // return redirect()->route('r_profil_pegawai')->with('success', 'Data pegawai berhasil diperbarui.');
        return redirect()->route('profil.index')->with('success', 'Data pegawai berhasil diperbarui.');
    }
    // fitur ganti username dan password
    public function profilPegawai_edit_login($nrp) {
        $profil = DB::table('pegawai')->where('nrp', $nrp)->first();
        // return view('profil_pegawai_edit', compact('profil'));
        return view('profil.edit_login', compact('profil'));
    }
    public function profilPegawai_update_login(Request $request, $nrp) {
        // dd($request->all(), $nrp);
        $request->validate([
            'username' => 'required|unique:pegawai,username,' . $nrp . ',nrp',
            'password' => 'required|confirmed',
        ]);
        DB::table('pegawai')->where('nrp', $nrp)->update([
            'username' => $request->username,
            'password' => bcrypt($request->password),
        ]);
        return redirect()->route('profil.index')->with('success', 'Data login berhasil diperbarui.');
    }

    // menghapus data pegawai
    public function profilPegawai_delete($nrp) {
        DB::table('pegawai')->where('nrp', $nrp)->delete();
        // return redirect()->route('r_profil_pegawai')->with('success', 'Data pegawai berhasil dihapus.');
        return redirect()->route('profil.index')->with('success', 'Data pegawai berhasil dihapus.');
    }

    // menampilkan isi dokumen CU
    public function dokumenCU_show($nrp) {
        $profil = DB::table('pegawai')->where('nrp', $nrp)->first();
        if (!$profil->cu) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $profil->cu; // path berkas di tabel database
        $publicPath = public_path('uploads/cu/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
        // return response()->file($publicPath, [
        //     'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        // ]);
        // try {
        //     //load file docx
        //     $phpWord = IOFactory::load($publicPath);
        //     //konversi format html
        //     $htmlWriter = IOFactory::createWriter($phpWord, 'HTML');
        //     // ambil output hrml
        //     ob_start();
        //     $htmlWriter->save('php://output');
        //     $htmlContent = ob_get_clean();
        // } catch (\Exception $e) {
        //     // pesan error
        //     abort(500, 'gagal proses dokumen: '.$e->getMessage());
        // }
        // // return html ke view blade
        // return view('profil.check', compact('htmlContent', 'profil'));
    }
    // menampilkan isi dokumen Kontrak Kerja
    public function dokumenKontrak_show($nrp) {
        $profil = DB::table('pegawai')->where('nrp', $nrp)->first();
        if (!$profil->kontrak_kerja) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $profil->kontrak_kerja; // path berkas di tabel database
        $publicPath = public_path('uploads/kontrak_kerja/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }
    // menampilkan isi dokumen Sertifikat
    public function dokumenSertifikat_show($nrp) {
        $profil = DB::table('pegawai')->where('nrp', $nrp)->first();
        if (!$profil->sertifikat) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $profil->sertifikat; // path berkas di tabel database
        $publicPath = public_path('uploads/sertifikat/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }
    // menampilkan isi dokumen Surat Keputusan
    public function dokumenKeputusan_show($nrp) {
        $profil = DB::table('pegawai')->where('nrp', $nrp)->first();
        if (!$profil->surat_keputusan) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $profil->surat_keputusan; // path berkas di tabel database
        $publicPath = public_path('uploads/surat_keputusan/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }
    // menampilkan isi dokumen SIP
    public function dokumenSIP_show($nrp) {
        $profil = DB::table('pegawai')->where('nrp', $nrp)->first();
        if (!$profil->sip) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $profil->sip; // path berkas di tabel database
        $publicPath = public_path('uploads/sip/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }
    // menampilkan isi dokumen STR
    public function dokumenSTR_show($nrp) {
        $profil = DB::table('pegawai')->where('nrp', $nrp)->first();
        if (!$profil->str) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $profil->str; // path berkas di tabel database
        $publicPath = public_path('uploads/str/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }// menampilkan isi dokumen lain
    public function dokumenLain_show($nrp) {
        $profil = DB::table('pegawai')->where('nrp', $nrp)->first();
        if (!$profil->dokumen_lain) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $profil->dokumen_lain; // path berkas di tabel database
        $publicPath = public_path('uploads/dokumen_lain/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }
}
