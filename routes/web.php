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

// Route :: get ('link blade.php', 'link ambil function controller', 'generate link href route')
Route::get('/profil_pegawai', 'ProfilController@profilpegawai_ambil')->name('r_profil_pegawai');
Route::get('/profil_pegawai_cek/{nrp}', 'ProfilController@profilpegawai_cek')->name('r_profil_pegawai_cek');
Route::get('/profil_pegawai_create', 'ProfilController@profilpegawai_create')->name('r_profil_pegawai_create');
Route::post('/profil_pegawai_store', 'ProfilController@profilpegawai_store')->name('r_profil_pegawai_store');

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', function () {
    return view('login');
});
Route::get('/dashboard', function () {
    return view('dashboard');
});
// Route::get('/profil_pegawai', function () {
//     return view('profil_pegawai');
// });
// login
Route::get('/login', 'LoginController@index')->name('login');
Route::post('/postlogin', 'LoginController@postlogin')->name('postlogin');
Route::get('/logout', 'LoginController@logout')->name('logout');

