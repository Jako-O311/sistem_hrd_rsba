<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// halaman login
Route::get('/', function () {
    return view('login');
});
// login
Route::get('/login', 'LoginController@index')->name('login');
Route::post('/postlogin', 'LoginController@postlogin')->name('postlogin');
Route::get('/logout', 'LoginController@logout')->name('logout');
// dashboard
// Route::get('/dashboard', 'LoginController@dashboard_index')->name('dashboard');
// Route::get('/dashboard', function () {
//     return view('dashboard');
// });
Route::group(['middleware' => ['cek_otoritas:admin']], function() {
    Route::get('/admin/dashboard', 'AdminController@dashboard_index')->name('admin.dashboard');
    Route::get('/admin/dashboard/show/cu/{nrp}', 'LoginController@dokumenCU_show')->name('admin.dashboard.cu');
    Route::get('/admin/dashboard/show/kontrak_kerja/{nrp}', 'LoginController@dokumenKontrak_show')->name('admin.dashboard.kontrak');
    Route::get('/admin/dashboard/show/sertifikat/{nrp}', 'LoginController@dokumenSertifikat_show')->name('admin.dashboard.sertifikat');
    Route::get('/admin/dashboard/show/surat_keputusan/{nrp}', 'LoginController@dokumenKeputusan_show')->name('admin.dashboard.keputusan');
    Route::get('/admin/dashboard/show/sip/{nrp}', 'LoginController@dokumenSIP_show')->name('admin.dashboard.sip');
    Route::get('/admin/dashboard/show/str/{nrp}', 'LoginController@dokumenSTR_show')->name('admin.dashboard.str');
    Route::get('/admin/dashboard/show/dokumen_lain/{nrp}', 'LoginController@dokumenLain_show')->name('admin.dashboard.dokumen_lain');
});
Route::group(['middleware' => ['cek_otoritas:sdm,iprs,pegawai']], function() {
    Route::get('/dashboard', 'LoginController@dashboard_index')->name('dashboard');
    Route::get('/dashboard/show/cu/{nrp}', 'LoginController@dokumenCU_show')->name('dashboard.cu');
    Route::get('/dashboard/show/kontrak_kerja/{nrp}', 'LoginController@dokumenKontrak_show')->name('dashboard.kontrak');
    Route::get('/dashboard/show/sertifikat/{nrp}', 'LoginController@dokumenSertifikat_show')->name('dashboard.sertifikat');
    Route::get('/dashboard/show/surat_keputusan/{nrp}', 'LoginController@dokumenKeputusan_show')->name('dashboard.keputusan');
    Route::get('/dashboard/show/sip/{nrp}', 'LoginController@dokumenSIP_show')->name('dashboard.sip');
    Route::get('/dashboard/show/str/{nrp}', 'LoginController@dokumenSTR_show')->name('dashboard.str');
    Route::get('/dashboard/show/dokumen_lain/{nrp}', 'LoginController@dokumenLain_show')->name('dashboard.dokumen_lain');
});
// Route::get('/admin/dashboard', function () {
//     return view('admin.dashboard');
// });
Route::group(['middleware' => ['cek_otoritas:admin','cek_aktif']], function() {
    Route::get('/admin/kategori_ruang/', 'AdminController@kategoriRuang_index')->name('admin.ruang.index');
    Route::get('/admin/kategori_ruang/create', 'AdminController@kategoriRuang_create')->name('admin.ruang.create');
    Route::post('/admin/kategori_ruang/store', 'AdminController@kategoriRuang_store')->name('admin.ruang.store');
    Route::get('/admin/kategori_ruang/edit/{id}', 'AdminController@kategoriRuang_edit')->name('admin.ruang.edit');
    Route::put('/admin/kategori_ruang/update/{id}', 'AdminController@kategoriRuang_update')->name('admin.ruang.update');
    Route::delete('/admin/kategori_ruang/delete/{id}', 'AdminController@kategoriRuang_destroy')->name('admin.ruang.destroy');
    Route::get('/admin/kategori_dokumen_int/', 'AdminController@kategoriDokumenInt_index')->name('admin.dok_internal.index');
    Route::get('/admin/kategori_dokumen_int/create', 'AdminController@kategoriDokumenInt_create')->name('admin.dok_internal.create');
    Route::post('/admin/kategori_dokumen_int/store', 'AdminController@kategoriDokumenInt_store')->name('admin.dok_internal.store');
    Route::get('/admin/kategori_dokumen_int/edit/{id}', 'AdminController@kategoriDokumenInt_edit')->name('admin.dok_internal.edit');
    Route::put('/admin/kategori_dokumen_int/update/{id}', 'AdminController@kategoriDokumenInt_update')->name('admin.dok_internal.update');
    Route::delete('/admin/kategori_dokumen_int/delete/{id}', 'AdminController@kategoriDokumenInt_destroy')->name('admin.dok_internal.destroy');
    Route::get('/admin/kategori_dokumen_eks/', 'AdminController@kategoriDokumenEks_index')->name('admin.dok_eksternal.index');
    Route::get('/admin/kategori_dokumen_eks/create', 'AdminController@kategoriDokumenEks_create')->name('admin.dok_eksternal.create');
    Route::post('/admin/kategori_dokumen_eks/store', 'AdminController@kategoriDokumenEks_store')->name('admin.dok_eksternal.store');
    Route::get('/admin/kategori_dokumen_eks/edit/{id}', 'AdminController@kategoriDokumenEks_edit')->name('admin.dok_eksternal.edit');
    Route::put('/admin/kategori_dokumen_eks/update/{id}', 'AdminController@kategoriDokumenEks_update')->name('admin.dok_eksternal.update');
    Route::delete('/admin/kategori_dokumen_eks/delete/{id}', 'AdminController@kategoriDokumenEks_destroy')->name('admin.dok_eksternal.destroy');
});

// Route::group(['middleware' => 'is_sdm'], function() {
// Route::group(['middleware' => ['auth', 'cek_otoritas:1,2']], function() {
Route::group(['middleware' => ['cek_otoritas:admin,sdm','cek_aktif']], function() {
    // manajemen profil pegawai
    Route::get('/profil', 'ProfilController@profilPegawai_ambil_aktif')->name('profil.index');
    // Route::get('/profil_1', 'ProfilController@profilPegawai_ambil_aktif')->name('profil.index_1');
    Route::get('/profil_tidak_aktif', 'ProfilController@profilPegawai_ambil_tidak_aktif')->name('profil.index_tidak_aktif');
    Route::get('/profil/create', 'ProfilController@profilPegawai_create')->name('profil.create');
    Route::post('/profil/store', 'ProfilController@profilPegawai_store')->name('profil.store');
    Route::get('/profil/cek/{nrp}', 'ProfilController@profilPegawai_cek')->name('profil.check');
    Route::get('/profil/edit/{nrp}', 'ProfilController@profilPegawai_edit')->name('profil.edit');
    Route::put('/profil/update/{nrp}', 'ProfilController@profilPegawai_update')->name('profil.update');
    Route::get('/profil/delete/{nrp}', 'ProfilController@profilPegawai_delete')->name('profil.delete'); //bugfix memakai route::get berfungsi, route:delete tidak bisa
    Route::get('/profil/edit/login/{nrp}', 'ProfilController@profilPegawai_edit_login')->name('profil.edit_login');
    Route::put('/profil/update/login/{nrp}', 'ProfilController@profilPegawai_update_login')->name('profil.update_login');
    Route::get('/profil/show/cu/{nrp}', 'ProfilController@dokumenCU_show')->name('profil.cu');
    Route::get('/profil/show/kontrak_kerja/{nrp}', 'ProfilController@dokumenKontrak_show')->name('profil.kontrak');
    Route::get('/profil/show/sertifikat/{nrp}', 'ProfilController@dokumenSertifikat_show')->name('profil.sertifikat');
    Route::get('/profil/show/surat_keputusan/{nrp}', 'ProfilController@dokumenKeputusan_show')->name('profil.keputusan');
    Route::get('/profil/show/sip/{nrp}', 'ProfilController@dokumenSIP_show')->name('profil.sip');
    Route::get('/profil/show/str/{nrp}', 'ProfilController@dokumenSTR_show')->name('profil.str');
    Route::get('/profil/show/dokumen_lain/{nrp}', 'ProfilController@dokumenLain_show')->name('profil.dokumen_lain');
    // manajemen berkas RS
    Route::get('/dokumen/dokumen_rs', 'DokumenController@dokumenRS_index')->name('dokumen_rs.index');
    Route::get('/dokumen/dokumen_rs/create', 'DokumenController@dokumenRS_create')->name('dokumen_rs.create');
    Route::post('/dokumen/dokumen_rs/store', 'DokumenController@dokumenRS_store')->name('dokumen_rs.store');
    Route::get('/dokumen/dokumen_rs/edit/{id}', 'DokumenController@dokumenRS_edit')->name('dokumen_rs.edit');
    Route::put('/dokumen/dokumen_rs/update/{id}', 'DokumenController@dokumenRS_update')->name('dokumen_rs.update');
    Route::delete('/dokumen/dokumen_rs/delete/{id}', 'DokumenController@dokumenRS_destroy')->name('dokumen_rs.destroy');
    // melihat isi berkas RS
    Route::get('/dokumen/dokumen_rs/show/{id}', 'DokumenController@dokumenRS_show')->name('dokumen_rs.show');
    // manajemen berkas SOP
    Route::get('/dokumen/sop', 'DokumenController@dokumenSOP_index')->name('sop.index');
    Route::get('/dokumen/sop/create', 'DokumenController@dokumenSOP_create')->name('sop.create');
    Route::post('/dokumen/sop/store', 'DokumenController@dokumenSOP_store')->name('sop.store');
    Route::get('/dokumen/sop/edit/{id}', 'DokumenController@dokumenSOP_edit')->name('sop.edit');
    Route::put('/dokumen/sop/update/{id}', 'DokumenController@dokumenSOP_update')->name('sop.update');
    Route::delete('/dokumen/sop/delete/{id}', 'DokumenController@dokumenSOP_destroy')->name('sop.destroy');
    // melihat isi berkas SOP
    Route::get('/dokumen/sop/show/{id}', 'DokumenController@dokumenSOP_show')->name('sop.show');
    // manajemen dokumen kerjasama eksternal
    Route::get('/dokumen/eksternal', 'DokumenController@dokumenEksternal_index')->name('kerjasama_eksternal.index');
    Route::get('/dokumen/eksternal/create', 'DokumenController@dokumenEksternal_create')->name('kerjasama_eksternal.create');
    Route::post('/dokumen/eksternal/store', 'DokumenController@dokumenEksternal_store')->name('kerjasama_eksternal.store');
    Route::get('/dokumen/eksternal/edit/{id}', 'DokumenController@dokumenEksternal_edit')->name('kerjasama_eksternal.edit');
    Route::put('/dokumen/eksternal/update/{id}', 'DokumenController@dokumenEksternal_update')->name('kerjasama_eksternal.update');
    Route::delete('/dokumen/eksternal/delete/{id}', 'DokumenController@dokumenEksternal_destroy')->name('kerjasama_eksternal.destroy');
    // melihat isi berkas eksternal
    Route::get('/dokumen/eksternal/show/{id}', 'DokumenController@dokumenEksternal_show')->name('kerjasama_eksternal.show');
    // manajemen dokumen internal
    Route::get('/dokumen/internal', 'DokumenController@dokumenInternal_index')->name('internal.index');
    Route::get('/dokumen/internal/create', 'DokumenController@dokumenInternal_create')->name('internal.create');
    Route::post('/dokumen/internal/store', 'DokumenController@dokumenInternal_store')->name('internal.store');
    Route::get('/dokumen/internal/edit/{id}', 'DokumenController@dokumenInternal_edit')->name('internal.edit');
    Route::put('/dokumen/internal/update/{id}', 'DokumenController@dokumenInternal_update')->name('internal.update');
    Route::delete('/dokumen/internal/delete/{id}', 'DokumenController@dokumenInternal_destroy')->name('internal.destroy');
    // melihat isi berkas internal
    Route::get('/dokumen/internal/show/{id}', 'DokumenController@dokumenInternal_show')->name('internal.show');
});
Route::group(['middleware' => ['cek_otoritas:admin,iprs','cek_aktif']], function() {
    // manajemen alat medis
    Route::get('/alat_medis', 'AlatMedisController@alatMedis_index')->name('alat_medis.index');
    Route::get('/alat_medis/create', 'AlatMedisController@alatMedis_create')->name('alat_medis.create');
    Route::post('/alat_medis/store', 'AlatMedisController@alatMedis_store')->name('alat_medis.store');
    Route::get('/alat_medis/edit/{id}', 'AlatMedisController@alatMedis_edit')->name('alat_medis.edit');
    Route::put('/alat_medis/update/{id}', 'AlatMedisController@alatMedis_update')->name('alat_medis.update');
    Route::delete('/alat_medis/delete/{id}', 'AlatMedisController@alatMedis_destroy')->name('alat_medis.destroy');
    // manajemen alat non-medis
    // Route::get('/alat_non_medis', 'AlatMedisController@alatNonMedis_index')->nama('alat_non_medis.index');
    Route::get('/alat_non_medis', 'AlatMedisController@alatNonMedis_index')->name('alat_non_medis.index');
    Route::get('/alat_non_medis/create', 'AlatMedisController@alatNonMedis_create')->name('alat_non_medis.create');
    Route::post('/alat_non_medis/store', 'AlatMedisController@alatNonMedis_store')->name('alat_non_medis.store');
    Route::get('/alat_non_medis/edit/{id}', 'AlatMedisController@alatNonMedis_edit')->name('alat_non_medis.edit');
    Route::put('/alat_non_medis/update/{id}', 'AlatMedisController@alatNonMedis_update')->name('alat_non_medis.update');
    Route::delete('/alat_non_medis/delete/{id}', 'AlatMedisController@alatNonMedis_destroy')->name('alat_non_medis.destroy');
    // index alat medis ruang pendaftaran
    Route::get('/alat_medis/ruang/pendaftaran', 'AlatMedisController@alatMedis_index_Pendaftaran')->name('alat_medis_pendaftaran.index');
    Route::get('/alat_medis/ruang/farmasi', 'AlatMedisController@alatMedis_index_Farmasi')->name('alat_medis_farmasi.index');
    Route::get('/alat_medis/ruang/igd', 'AlatMedisController@alatMedis_index_IGD')->name('alat_medis_igd.index');
    Route::get('/alat_medis/ruang/iko', 'AlatMedisController@alatMedis_index_IKO')->name('alat_medis_iko.index');
    Route::get('/alat_medis/ruang/kantor', 'AlatMedisController@alatMedis_index_Kantor')->name('alat_medis_kantor.index');
    Route::get('/alat_medis/ruang/kelas_1_vip', 'AlatMedisController@alatMedis_index_Kelas_1_VIP')->name('alat_medis_kelas_1_vip.index');
    Route::get('/alat_medis/ruang/kelas_2_3', 'AlatMedisController@alatMedis_index_Kelas_2_3')->name('alat_medis_kelas_2_3.index');
    Route::get('/alat_medis/ruang/nakes_lain', 'AlatMedisController@alatMedis_index_Nakes_Lain')->name('alat_medis_nakes_lain.index');
    Route::get('/alat_medis/ruang/kasir', 'AlatMedisController@alatMedis_index_Kasir')->name('alat_medis_kasir.index');
    Route::get('/alat_medis/ruang/laboratorium', 'AlatMedisController@alatMedis_index_Laboratorium')->name('alat_medis_laboratorium.index');
    Route::get('/alat_medis/ruang/poli', 'AlatMedisController@alatMedis_index_Poli')->name('alat_medis_poli.index');
    Route::get('/alat_medis/ruang/icu', 'AlatMedisController@alatMedis_index_ICU')->name('alat_medis_icu.index');
    Route::get('/alat_medis/ruang/vk', 'AlatMedisController@alatMedis_index_VK')->name('alat_medis_vk.index');
    Route::get('/alat_medis/ruang/sdm', 'AlatMedisController@alatMedis_index_SDM')->name('alat_medis_sdm.index');
    // index alat non-medis ruang pendaftaran
    Route::get('/alat_non_medis/ruang/pendaftaran', 'AlatMedisController@alatNonMedis_index_Pendaftaran')->name('alat_non_medis_pendaftaran.index');
    Route::get('/alat_non_medis/ruang/farmasi', 'AlatMedisController@alatNonMedis_index_Farmasi')->name('alat_non_medis_farmasi.index');
    Route::get('/alat_non_medis/ruang/igd', 'AlatMedisController@alatNonMedis_index_IGD')->name('alat_non_medis_igd.index');
    Route::get('/alat_non_medis/ruang/iko', 'AlatMedisController@alatNonMedis_index_IKO')->name('alat_non_medis_iko.index');
    Route::get('/alat_non_medis/ruang/kantor', 'AlatMedisController@alatNonMedis_index_Kantor')->name('alat_non_medis_kantor.index');
    Route::get('/alat_non_medis/ruang/kelas_1_vip', 'AlatMedisController@alatNonMedis_index_Kelas_1_VIP')->name('alat_non_medis_kelas_1_vip.index');
    Route::get('/alat_non_medis/ruang/kelas_2_3', 'AlatMedisController@alatNonMedis_index_Kelas_2_3')->name('alat_non_medis_kelas_2_3.index');
    Route::get('/alat_non_medis/ruang/nakes_lain', 'AlatMedisController@alatNonMedis_index_Nakes_Lain')->name('alat_non_medis_nakes_lain.index');
    Route::get('/alat_non_medis/ruang/kasir', 'AlatMedisController@alatNonMedis_index_Kasir')->name('alat_non_medis_kasir.index');
    Route::get('/alat_non_medis/ruang/laboratorium', 'AlatMedisController@alatNonMedis_index_Laboratorium')->name('alat_non_medis_laboratorium.index');
    Route::get('/alat_non_medis/ruang/poli', 'AlatMedisController@alatNonMedis_index_Poli')->name('alat_non_medis_poli.index');
    Route::get('/alat_non_medis/ruang/icu', 'AlatMedisController@alatNonMedis_index_ICU')->name('alat_non_medis_icu.index');
    Route::get('/alat_non_medis/ruang/vk', 'AlatMedisController@alatNonMedis_index_VK')->name('alat_non_medis_vk.index');
    Route::get('/alat_non_medis/ruang/sdm', 'AlatMedisController@alatNonMedis_index_SDM')->name('alat_non_medis_sdm.index');
});



// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/profil_pegawai', function () {
//     return view('profil_pegawai');
// });
// Route :: get ('link blade.php', 'link ambil function controller', 'generate link href route')
// Route::get('/profil_pegawai', 'ProfilController@profilpegawai_ambil')->name('r_profil_pegawai');
// Route::get('/profil_pegawai_cek/{nrp}', 'ProfilController@profilpegawai_cek')->name('r_profil_pegawai_cek');
// Route::get('/profil_pegawai_create', 'ProfilController@profilpegawai_create')->name('r_profil_pegawai_create');
// Route::post('/profil_pegawai', 'ProfilController@profilpegawai_store')->name('r_profil_pegawai_store');
// Route::get('/profil_pegawai_edit/{nrp}', 'ProfilController@profilpegawai_edit')->name('r_profil_pegawai_edit');
// Route::put('/profil_pegawai/{nrp}', 'ProfilController@profilpegawai_update')->name('r_profil_pegawai_update');
// Route::get('/profil_pegawai_delete/{nrp}', 'ProfilController@profilpegawai_delete')->name('r_profil_pegawai_delete');
// note: perlu buat app/model nanti untuk store data
