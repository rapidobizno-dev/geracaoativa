<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Site\HomeController;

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
Route::get('/', [HomeController::class, 'index'])->name('site.home.index');

Route::get('/dash', function () {
    return view('admin.dash.index');
})->name('dash');

// routes/web.php
Route::get('/inscricao', function () {
    return view('form._formRegistration.index');
})->name('inscricao');

Route::get('/sobre', function () {
    return view('site.abouts.index');
})->name('sobre');

Route::get('/contacte', function () {
    return view('site.contacts.index');
})->name('contacte');

Route::get('/team', function () {
    return view('site.team.index');
})->name('team');

Route::get('/evento', function () {
    return view('site.event.index');
})->name('evento');

Route::get('/imagens', function () {
    return view('site.galleries.images.index');
})->name('imagens');

Route::get('/videos', function () {
    return view('site.galleries.videos.index');
})->name('videos');
