<?php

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
Route::get('/dashboard', function () {
    return view('dashboard');
});
// Route::get('/dashboard', 'DashboardController@index')->name('dashboard');

Route::group(['middleware' => 'is_sdm'], function() {
    // manajemen profil pegawai
    Route::get('/profil', 'ProfilController@profilPegawai_ambil')->name('profil.index');
    Route::get('/profil/create', 'ProfilController@profilPegawai_create')->name('profil.create');
    Route::post('/profil', 'ProfilController@profilPegawai_store')->name('profil.store');
    Route::get('/profil/{nrp}', 'ProfilController@profilPegawai_cek')->name('profil.check');
    Route::get('/profil/edit/{nrp}', 'ProfilController@profilPegawai_edit')->name('profil.edit');
    Route::put('/profil/update/{nrp}', 'ProfilController@profilPegawai_update')->name('profil.update');
    Route::get('/profil/delete/{nrp}', 'ProfilController@profilPegawai_delete')->name('profil.delete'); //bugfix memakai route::get berfungsi, route:delete tidak bisa
    Route::get('/profil/edit/login/{nrp}', 'ProfilController@profilPegawai_edit_login')->name('profil.edit_login');
    Route::put('/profil/update_login/{nrp}', 'ProfilController@profilPegawai_update_login')->name('profil.update_login');
    // manajemen berkas RS
    Route::get('/dokumen_rs', 'DokumenController@dokumenRS_index')->name('dokumen_rs.index');
    Route::get('/dokumen_rs/create', 'DokumenController@dokumenRS_create')->name('dokumen_rs.create');
    Route::post('/dokumen_rs', 'DokumenController@dokumenRS_store')->name('dokumen_rs.store');
    Route::get('/dokumen_rs/edit/{id}', 'DokumenController@dokumenRS_edit')->name('dokumen_rs.edit');
    Route::put('/dokumen_rs/{id}', 'DokumenController@dokumenRS_update')->name('dokumen_rs.update');
    Route::delete('/dokumen_rs/{id}', 'DokumenController@dokumenRS_destroy')->name('dokumen_rs.destroy');
    // melihat isi berkas RS
    Route::get('/dokumen_rs/show/{id}', 'DokumenController@dokumenRS_show')->name('dokumen_rs.show');
    // manajemen berkas SOP
    Route::get('/sop', 'DokumenController@dokumenSOP_index')->name('sop.index');
    Route::get('/sop/create', 'DokumenController@dokumenSOP_create')->name('sop.create');
    Route::post('/sop', 'DokumenController@dokumenSOP_store')->name('sop.store');
    Route::get('/sop/edit/{id}', 'DokumenController@dokumenSOP_edit')->name('sop.edit');
    Route::put('/sop/{id}', 'DokumenController@dokumenSOP_update')->name('sop.update');
    Route::delete('/sop/{id}', 'DokumenController@dokumenSOP_destroy')->name('sop.destroy');
    // melihat isi berkas SOP
    Route::get('/sop/show/{id}', 'DokumenController@dokumenSOP_show')->name('sop.show');
});
Route::group(['middleware' => 'is_iprs'], function() {
    // manajemen alat medis
    Route::get('/alat_medis', 'AlatMedisController@alatMedis_index')->name('alat_medis.index');
    Route::get('/alat_medis/create', 'AlatMedisController@alatMedis_create')->name('alat_medis.create');
    Route::post('/alat_medis', 'AlatMedisController@alatMedis_store')->name('alat_medis.store');
    Route::get('/alat_medis/edit/{id}', 'AlatMedisController@alatMedis_edit')->name('alat_medis.edit');
    Route::put('/alat_medis/{id}', 'AlatMedisController@alatMedis_update')->name('alat_medis.update');
    Route::delete('/alat_medis/{id}', 'AlatMedisController@alatMedis_destroy')->name('alat_medis.destroy');
    // manajemen alat non-medis
    // Route::get('/alat_non_medis', 'AlatMedisController@alatNonMedis_index')->nama('alat_non_medis.index');
    Route::get('/alat_non_medis', 'AlatMedisController@alatNonMedis_index')->name('alat_non_medis.index');
    Route::get('/alat_non_medis/create', 'AlatMedisController@alatNonMedis_create')->name('alat_non_medis.create');
    Route::post('/alat_non_medis', 'AlatMedisController@alatNonMedis_store')->name('alat_non_medis.store');
    Route::get('/alat_non_medis/edit/{id}', 'AlatMedisController@alatNonMedis_edit')->name('alat_non_medis.edit');
    Route::put('/alat_non_medis/{id}', 'AlatMedisController@alatNonMedis_update')->name('alat_non_medis.update');
    Route::delete('/alat_non_medis/{id}', 'AlatMedisController@alatNonMedis_destroy')->name('alat_non_medis.destroy');
});
Route::group(['middleware' => 'is_admin'], function() {
    // manajemen profil pegawai
    Route::get('/profil', 'ProfilController@profilPegawai_ambil')->name('profil.index');
    Route::get('/profil/create', 'ProfilController@profilPegawai_create')->name('profil.create');
    Route::post('/profil', 'ProfilController@profilPegawai_store')->name('profil.store');
    Route::get('/profil/{nrp}', 'ProfilController@profilPegawai_cek')->name('profil.check');
    Route::get('/profil/edit/{nrp}', 'ProfilController@profilPegawai_edit')->name('profil.edit');
    Route::put('/profil/update/{nrp}', 'ProfilController@profilPegawai_update')->name('profil.update');
    Route::get('/profil/delete/{nrp}', 'ProfilController@profilPegawai_delete')->name('profil.delete'); //bugfix memakai route::get berfungsi, route:delete tidak bisa
    Route::get('/profil/edit/login/{nrp}', 'ProfilController@profilPegawai_edit_login')->name('profil.edit_login');
    Route::put('/profil/update_login/{nrp}', 'ProfilController@profilPegawai_update_login')->name('profil.update_login');
    // manajemen berkas RS
    Route::get('/dokumen_rs', 'DokumenController@dokumenRS_index')->name('dokumen_rs.index');
    Route::get('/dokumen_rs/create', 'DokumenController@dokumenRS_create')->name('dokumen_rs.create');
    Route::post('/dokumen_rs', 'DokumenController@dokumenRS_store')->name('dokumen_rs.store');
    Route::get('/dokumen_rs/edit/{id}', 'DokumenController@dokumenRS_edit')->name('dokumen_rs.edit');
    Route::put('/dokumen_rs/{id}', 'DokumenController@dokumenRS_update')->name('dokumen_rs.update');
    Route::delete('/dokumen_rs/{id}', 'DokumenController@dokumenRS_destroy')->name('dokumen_rs.destroy');
    // melihat isi berkas RS
    Route::get('/dokumen_rs/show/{id}', 'DokumenController@dokumenRS_show')->name('dokumen_rs.show');
    // manajemen berkas SOP
    Route::get('/sop', 'DokumenController@dokumenSOP_index')->name('sop.index');
    Route::get('/sop/create', 'DokumenController@dokumenSOP_create')->name('sop.create');
    Route::post('/sop', 'DokumenController@dokumenSOP_store')->name('sop.store');
    Route::get('/sop/edit/{id}', 'DokumenController@dokumenSOP_edit')->name('sop.edit');
    Route::put('/sop/{id}', 'DokumenController@dokumenSOP_update')->name('sop.update');
    Route::delete('/sop/{id}', 'DokumenController@dokumenSOP_destroy')->name('sop.destroy');
    // melihat isi berkas SOP
    Route::get('/sop/show/{id}', 'DokumenController@dokumenSOP_show')->name('sop.show');
    // manajemen alat medis
    Route::get('/alat_medis', 'AlatMedisController@alatMedis_index')->name('alat_medis.index');
    Route::get('/alat_medis/create', 'AlatMedisController@alatMedis_create')->name('alat_medis.create');
    Route::post('/alat_medis', 'AlatMedisController@alatMedis_store')->name('alat_medis.store');
    Route::get('/alat_medis/edit/{id}', 'AlatMedisController@alatMedis_edit')->name('alat_medis.edit');
    Route::put('/alat_medis/{id}', 'AlatMedisController@alatMedis_update')->name('alat_medis.update');
    Route::delete('/alat_medis/{id}', 'AlatMedisController@alatMedis_destroy')->name('alat_medis.destroy');
    // manajemen alat non-medis
    // Route::get('/alat_non_medis', 'AlatMedisController@alatNonMedis_index')->nama('alat_non_medis.index');
    Route::get('/alat_non_medis', 'AlatMedisController@alatNonMedis_index')->name('alat_non_medis.index');
    Route::get('/alat_non_medis/create', 'AlatMedisController@alatNonMedis_create')->name('alat_non_medis.create');
    Route::post('/alat_non_medis', 'AlatMedisController@alatNonMedis_store')->name('alat_non_medis.store');
    Route::get('/alat_non_medis/edit/{id}', 'AlatMedisController@alatNonMedis_edit')->name('alat_non_medis.edit');
    Route::put('/alat_non_medis/{id}', 'AlatMedisController@alatNonMedis_update')->name('alat_non_medis.update');
    Route::delete('/alat_non_medis/{id}', 'AlatMedisController@alatNonMedis_destroy')->name('alat_non_medis.destroy');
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
