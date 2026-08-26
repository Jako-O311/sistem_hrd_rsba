<?php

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
// dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
});
// Route::get('/dashboard', 'DashboardController@index')->name('dashboard');
// manajemen profil pegawai
Route::get('/profil', 'ProfilController@profilpegawai_ambil')->name('profil.index');
Route::get('/profil/create', 'ProfilController@profilpegawai_create')->name('profil.create');
Route::post('/profil', 'ProfilController@profilpegawai_store')->name('profil.store');
Route::get('/profil/{nrp}', 'ProfilController@profilpegawai_cek')->name('profil.check');
Route::get('/profil/edit/{nrp}', 'ProfilController@profilpegawai_edit')->name('profil.edit');
Route::put('/profil/{nrp}', 'ProfilController@profilpegawai_update')->name('profil.update');
Route::get('/profil/delete/{nrp}', 'ProfilController@profilpegawai_delete')->name('profil.delete'); //bugfix memakai route::get berfungsi, route:delete tidak bisa

// Route :: get ('link blade.php', 'link ambil function controller', 'generate link href route')
// Route::get('/profil_pegawai', 'ProfilController@profilpegawai_ambil')->name('r_profil_pegawai');
// Route::get('/profil_pegawai_cek/{nrp}', 'ProfilController@profilpegawai_cek')->name('r_profil_pegawai_cek');
// Route::get('/profil_pegawai_create', 'ProfilController@profilpegawai_create')->name('r_profil_pegawai_create');
// Route::post('/profil_pegawai', 'ProfilController@profilpegawai_store')->name('r_profil_pegawai_store');
// Route::get('/profil_pegawai_edit/{nrp}', 'ProfilController@profilpegawai_edit')->name('r_profil_pegawai_edit');
// Route::put('/profil_pegawai/{nrp}', 'ProfilController@profilpegawai_update')->name('r_profil_pegawai_update');
// Route::get('/profil_pegawai_delete/{nrp}', 'ProfilController@profilpegawai_delete')->name('r_profil_pegawai_delete');
// note: perlu buat app/model nanti untuk store data

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', function () {
    return view('login');
});
// Route::get('/profil_pegawai', function () {
//     return view('profil_pegawai');
// });
// login
Route::get('/login', 'LoginController@index')->name('login');
Route::post('/postlogin', 'LoginController@postlogin')->name('postlogin');
Route::get('/logout', 'LoginController@logout')->name('logout');

