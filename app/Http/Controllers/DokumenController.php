<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DokumenController extends Controller
{
    // menampilkan data dokumen RS
    public function dokumenRS_index() {
        $dokumen_rs = DB::table('dokumen_rs')->get();
        // $dokumen_rs = DB::table('dokumen_rs')->paginate(10);
        return view('dokumen.dokumen_rs.index', compact('dokumen_rs'));
    }
    // menambah data dokumen RS
    public function dokumenRS_create() {
        return view('dokumen.dokumen_rs.create');
    }
    public function dokumenRS_store(Request $request) {
        $url_berkas = ""; // variabel
        //validasi data
        $request->validate([
            'nama' => 'required',
            'deskripsi' => 'required',
            'tgl_mou' => 'required',
            'url_berkas' => 'max:20480',
        ]);
        $id_generate = Str::random(10); // syntax ganti untuk menggunakan random generator untuk keamanan id berkas
        // syntax upload berkas
        if ($file = $request->file('url_berkas')) {
            $destinasiFile = 'uploads/dokumen_rs'; // path tujuan
            $namaFile = date('YmdHis') . '_' . $file->getClientOriginalName();
            $file->move($destinasiFile, $namaFile);
            $url_berkas = $namaFile; // simpan file
        }
        // simpan data berkas ke database
        DB::table('dokumen_rs')->insert([
            'id' => $id_generate,
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'tgl_mou' => $request->tgl_mou,
            'url_berkas' => $url_berkas,
        ]);
        return redirect()->route('dokumen_rs.index')->with('success', 'Berkas Dokumen RS berhasil dimasukan');
    }
    // update data dokumen RS
    public function dokumenRS_edit($id) {
        $dokumen_rs = DB::table('dokumen_rs')->where('id', $id)->first();
        return view('dokumen.dokumen_rs.edit', compact('dokumen_rs'));
    }
    public function dokumenRS_update(Request $request, $id) {
        // validasi data
        $request->validate([
            'nama' => 'required',
            'deskripsi' => 'required',
            'tgl_mou' => 'required',
            'url_berkas' => 'nullable|max:20480',
        ]);
        $dataLama = DB::table('dokumen_rs')->where('id', $id)->first();
        $dataBaru = [
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'tgl_mou' => $request->tgl_mou,
        ];
        // logika mengecek berkas baru
        if ($request->hasFile('url_berkas')) {
            // hapus file lama
            if ($dataLama->url_berkas && file_exists(public_path('uploads/dokumen_rs/' . $dataLama->url_berkas))) {
                unlink(public_path('uploads/dokumen_rs/' . $dataLama->url_berkas));
            }
            // syntax upload berkas
            $file = $request->file('url_berkas');
            $destinasiFile = 'uploads/dokumen_rs'; // path tujuan
            $namaFile = date('YmdHis') . '_' . $file->getClientOriginalName();
            $file->move($destinasiFile, $namaFile);
            $dataBaru['url_berkas'] = $namaFile; // update file
        }
        // update data ke database
        DB::table('dokumen_rs')->where('id', $id)->update($dataBaru);
        return redirect()->route('dokumen_rs.index')->with('success', 'Berkas Dokumen RS berhasil diupdate');
    }
    // hapus dokumen RS
    public function dokumenRS_destroy($id) {
        DB::table('dokumen_rs')->where('id', $id)->delete();
        return redirect()->route('dokumen_rs.index')->with('success', 'Berkas Dokumen RS berhasil dihapus');
    }
    // menampilkan isi dokumen
    public function dokumenRS_show($id) {
        $dokumen_rs = DB::table('dokumen_rs')->where('id', $id)->first();
        if (!$dokumen_rs) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $dokumen_rs->url_berkas; // path berkas di tabel database
        $publicPath = public_path('uploads/dokumen_rs/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }

    // menampilkan data dokumen SOP
    public function dokumenSOP_index() {
        $sop = DB::table('dokumen_sop')->get();
        // $sop = DB::table('dokumen_sop')->paginate(10);
        return view('dokumen.sop.index', compact('sop'));
    }
    // menambah data dokumen SOP
    public function dokumenSOP_create() {
        return view('dokumen.sop.create');
    }
    public function dokumenSOP_store(Request $request) {
        $url_berkas = ""; // variabel
        //validasi data
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
            'tgl_dikeluarkan' => 'required',
            'url_berkas' => 'max:20480',
        ]);
        $id_generate = Str::random(10); // syntax ganti untuk menggunakan random generator untuk keamanan id berkas
        // syntax upload berkas
        if ($file = $request->file('url_berkas')) {
            $destinasiFile = 'uploads/sop'; // path tujuan
            $namaFile = date('YmdHis') . '_' . $file->getClientOriginalName();
            $file->move($destinasiFile, $namaFile);
            $url_berkas = $namaFile; // simpan file
        }
        // simpan data berkas ke database
        DB::table('dokumen_sop')->insert([
            'id' => $id_generate,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tgl_dikeluarkan' => $request->tgl_dikeluarkan,
            'url_berkas' => $url_berkas,
        ]);
        return redirect()->route('sop.index')->with('success', 'Berkas SOP berhasil dimasukan');
    }
    // update data dokumen SOP
    public function dokumenSOP_edit($id) {
        $sop = DB::table('dokumen_sop')->where('id', $id)->first();
        return view('dokumen.sop.edit', compact('sop'));
    }
    public function dokumenSOP_update(Request $request, $id) {
        // validasi data
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
            'tgl_dikeluarkan' => 'required',
            'url_berkas' => 'nullable|max:20480',
        ]);
        $dataLama = DB::table('dokumen_sop')->where('id', $id)->first();
        $dataBaru = [
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tgl_dikeluarkan' => $request->tgl_dikeluarkan,
        ];
        // logika mengecek berkas baru
        if ($request->hasFile('url_berkas')) {
            // hapus file lama
            if ($dataLama->url_berkas && file_exists(public_path('uploads/sop/' . $dataLama->url_berkas))) {
                unlink(public_path('uploads/sop/' . $dataLama->url_berkas));
            }
            // syntax upload berkas
            $file = $request->file('url_berkas');
            $destinasiFile = 'uploads/sop'; // path tujuan
            $namaFile = date('YmdHis') . '_' . $file->getClientOriginalName();
            $file->move($destinasiFile, $namaFile);
            $dataBaru['url_berkas'] = $namaFile; // update file
        }
        // update data ke database
        DB::table('dokumen_sop')->where('id', $id)->update($dataBaru);
        return redirect()->route('sop.index')->with('success', 'Berkas SOP berhasil diupdate');
    }
    // hapus SOP
    public function dokumenSOP_destroy($id) {
        DB::table('dokumen_sop')->where('id', $id)->delete();
        return redirect()->route('sop.index')->with('success', 'Berkas SOP berhasil dihapus');
    }
    // menampilkan isi dokumen
    public function dokumenSOP_show($id) {
        $sop = DB::table('dokumen_sop')->where('id', $id)->first();
        if (!$sop) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $sop->url_berkas; // path berkas di tabel database
        $publicPath = public_path('uploads/sop/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }

    // menampilkan data dokumen kerjasama eksternal
    public function dokumenEksternal_index() {
        // $dokumen_eks = DB::table('dokumen_eks')->get();
        $dokumen_eks = DB::table('dokumen_eks')->join('kategori_berkas_eks', 'dokumen_eks.id_kategori', '=', 'kategori_berkas_eks.id')
        ->select('dokumen_eks.*', 'kategori_berkas_eks.kategori as kategori')
        ->get(); // inner join tabel dokumen eksternal dan tabel kategori berkas ekternal untuk menampilkan kategori dokumen
        // alert untuk pesan peringatan masa waktu dokumen
        $masaWaktuHabis = DB::table('dokumen_eks')->where('tgl_mou_akhir', '<=', Carbon::now())->get();
        $masaWaktuAkanHabis = DB::table('dokumen_eks')->whereBetween('tgl_mou_akhir', [Carbon::now(), Carbon::now()->addDays(30)])->get();
        return view('dokumen.kerjasama_eksternal.index', compact('dokumen_eks', 'masaWaktuHabis', 'masaWaktuAkanHabis'));
    }
    // menambah data dokumen eksternal
    public function dokumenEksternal_create() {
        $list_berkas_eks = DB::table('kategori_berkas_eks')->get();
        return view('dokumen.kerjasama_eksternal.create', compact('list_berkas_eks'));
    }
    public function dokumenEksternal_store(Request $request) {
        $url_berkas = ""; // variabel
        //validasi data
        $request->validate([
            'nama_berkas' => 'required',
            'deskripsi' => 'required',
            'id_kategori' => 'required',
            'tgl_mou' => 'required',
            'tgl_mou_akhir' => 'required',
            'url_berkas' => 'max:20480',
        ]);
        $id_generate = Str::random(10); // syntax ganti untuk menggunakan random generator untuk keamanan id berkas
        // syntax upload berkas
        if ($file = $request->file('url_berkas')) {
            $destinasiFile = 'uploads/kerjasama_eksternal'; // path tujuan
            $namaFile = date('YmdHis') . '_' . $file->getClientOriginalName();
            $file->move($destinasiFile, $namaFile);
            $url_berkas = $namaFile; // simpan file
        }
        // simpan data berkas ke database
        DB::table('dokumen_eks')->insert([
            'id' => $id_generate,
            'nama_berkas' => $request->nama_berkas,
            'deskripsi' => $request->deskripsi,
            'id_kategori' => $request->id_kategori,
            'tgl_mou' => $request->tgl_mou,
            'tgl_mou_akhir' => $request->tgl_mou_akhir,
            'url_berkas' => $url_berkas,
        ]);
        return redirect()->route('kerjasama_eksternal.index')->with('success', 'Berkas berhasil dimasukan');
    }
    // update data dokumen eksternal
    public function dokumenEksternal_edit($id) {
        $dokumen_eks = DB::table('dokumen_eks')->where('id', $id)->first();
        $list_berkas_eks = DB::table('kategori_berkas_eks')->get();
        return view('dokumen.kerjasama_eksternal.edit', compact('dokumen_eks', 'list_berkas_eks'));
    }
    public function dokumenEksternal_update(Request $request, $id) {
        // validasi data
        $request->validate([
            'nama_berkas' => 'required',
            'deskripsi' => 'required',
            'id_kategori' => 'required',
            'tgl_mou' => 'required',
            'tgl_mou_akhir' => 'required',
            'url_berkas' => 'nullable|max:20480',
        ]);
        $dataLama = DB::table('dokumen_eks')->where('id', $id)->first();
        $dataBaru = [
            'nama_berkas' => $request->nama_berkas,
            'deskripsi' => $request->deskripsi,
            'id_kategori' => $request->id_kategori,
            'tgl_mou' => $request->tgl_mou,
            'tgl_mou_akhir' => $request->tgl_mou_akhir,
        ];
        // logika mengecek berkas baru
        if ($request->hasFile('url_berkas')) {
            // hapus file lama
            if ($dataLama->url_berkas && file_exists(public_path('uploads/kerjasama_eksternal/' . $dataLama->url_berkas))) {
                unlink(public_path('uploads/kerjasama_eksternal/' . $dataLama->url_berkas));
            }
            // syntax upload berkas
            $file = $request->file('url_berkas');
            $destinasiFile = 'uploads/kerjasama_eksternal'; // path tujuan
            $namaFile = date('YmdHis') . '_' . $file->getClientOriginalName();
            $file->move($destinasiFile, $namaFile);
            $dataBaru['url_berkas'] = $namaFile; // update file
        }
        // update data ke database
        DB::table('dokumen_eks')->where('id', $id)->update($dataBaru);
        return redirect()->route('kerjasama_eksternal.index')->with('success', 'Berkas berhasil diupdate');
    }
    // hapus dokumen eksternal
    public function dokumenEksternal_destroy($id) {
        DB::table('dokumen_eks')->where('id', $id)->delete();
        return redirect()->route('kerjasama_eksternal.index')->with('success', 'Berkas berhasil dihapus');
    }
    // menampilkan isi dokumen
    public function dokumenEksternal_show($id) {
        $dokumen_eks = DB::table('dokumen_eks')->where('id', $id)->first();
        if (!$dokumen_eks) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $dokumen_eks->url_berkas; // path berkas di tabel database
        $publicPath = public_path('uploads/kerjasama_eksternal/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }

    // menampilkan data dokumen internal
    public function dokumenInternal_index() {
        // $dokumen_int = DB::table('dokumen_int')->get();
        $dokumen_int = DB::table('dokumen_int')->join('kategori_berkas_int', 'dokumen_int.id_kategori', '=', 'kategori_berkas_int.id')
        ->select('dokumen_int.*', 'kategori_berkas_int.kategori as kategori')
        ->get(); // inner join tabel dokumen eksternal dan tabel kategori berkas ekternal untuk menampilkan kategori dokumen
        return view('dokumen.internal.index', compact('dokumen_int'));
    }
    // menambah data dokumen eksternal
    public function dokumenInternal_create() {
        $list_berkas_int = DB::table('kategori_berkas_int')->get();
        return view('dokumen.internal.create', compact('list_berkas_int'));
    }
    public function dokumenInternal_store(Request $request) {
        $url_berkas = ""; // variabel
        //validasi data
        $request->validate([
            'nama_berkas' => 'required',
            'deskripsi' => 'required',
            'id_kategori' => 'required',
            'tanggal' => 'required',
            'url_berkas' => 'max:20480',
        ]);
        $id_generate = Str::random(10); // syntax ganti untuk menggunakan random generator untuk keamanan id berkas
        // syntax upload berkas
        if ($file = $request->file('url_berkas')) {
            $destinasiFile = 'uploads/internal'; // path tujuan
            $namaFile = date('YmdHis') . '_' . $file->getClientOriginalName();
            $file->move($destinasiFile, $namaFile);
            $url_berkas = $namaFile; // simpan file
        }
        // simpan data berkas ke database
        DB::table('dokumen_int')->insert([
            'id' => $id_generate,
            'nama_berkas' => $request->nama_berkas,
            'deskripsi' => $request->deskripsi,
            'id_kategori' => $request->id_kategori,
            'tanggal' => $request->tanggal,
            'url_berkas' => $url_berkas,
        ]);
        return redirect()->route('internal.index')->with('success', 'Berkas berhasil dimasukan');
    }
    // update data dokumen eksternal
    public function dokumenInternal_edit($id) {
        $dokumen_int = DB::table('dokumen_int')->where('id', $id)->first();
        $list_berkas_int = DB::table('kategori_berkas_int')->get();
        return view('dokumen.internal.edit', compact('dokumen_int', 'list_berkas_int'));
    }
    public function dokumenInternal_update(Request $request, $id) {
        // validasi data
        $request->validate([
            'nama_berkas' => 'required',
            'deskripsi' => 'required',
            'id_kategori' => 'required',
            'tanggal' => 'required',
            'url_berkas' => 'nullable|max:20480',
        ]);
        $dataLama = DB::table('dokumen_int')->where('id', $id)->first();
        $dataBaru = [
            'nama_berkas' => $request->nama_berkas,
            'deskripsi' => $request->deskripsi,
            'id_kategori' => $request->id_kategori,
            'tanggal' => $request->tanggal,
        ];
        // logika mengecek berkas baru
        if ($request->hasFile('url_berkas')) {
            // hapus file lama
            if ($dataLama->url_berkas && file_exists(public_path('uploads/internal/' . $dataLama->url_berkas))) {
                unlink(public_path('uploads/internal/' . $dataLama->url_berkas));
            }
            // syntax upload berkas
            $file = $request->file('url_berkas');
            $destinasiFile = 'uploads/internal'; // path tujuan
            $namaFile = date('YmdHis') . '_' . $file->getClientOriginalName();
            $file->move($destinasiFile, $namaFile);
            $dataBaru['url_berkas'] = $namaFile; // update file
        }
        // update data ke database
        DB::table('dokumen_int')->where('id', $id)->update($dataBaru);
        return redirect()->route('internal.index')->with('success', 'Berkas berhasil diupdate');
    }
    // hapus dokumen eksternal
    public function dokumenInternal_destroy($id) {
        DB::table('dokumen_int')->where('id', $id)->delete();
        return redirect()->route('internal.index')->with('success', 'Berkas berhasil dihapus');
    }
    // menampilkan isi dokumen
    public function dokumenInternal_show($id) {
        $dokumen_int = DB::table('dokumen_int')->where('id', $id)->first();
        if (!$dokumen_int) { // peringatan jika file tidak ditemukan
            abort(404, 'File tidak ditemukan di database.');
        }
        $filePath = $dokumen_int->url_berkas; // path berkas di tabel database
        $publicPath = public_path('uploads/internal/' . $filePath); // path berkas yang tersimpan di sistem
        if (!file_exists($publicPath)) {
            abort(404, 'File tidak ditemukan di server.');
        }
        return response()->file($publicPath);
    }
}
