<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\TeamMemberController;
use App\Http\Controllers\Site\EventController;
use App\Http\Controllers\Site\EventParticipantController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\DashboardController;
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


Route::prefix('eventos')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('site.event.index');
    Route::get('/detalhes/{slug}', [EventController::class, 'detail'])->name('site.event.detail');
    Route::get('/inscricao/{event}', [EventParticipantController::class, 'create'])->name('site.participants.create');
    Route::post('/inscricao', [EventParticipantController::class, 'store'])->name('site.participants.store');
    Route::get('/inscricao/sucesso/{participant}', [EventParticipantController::class, 'success'])->name('site.participants.success');
});
   Route::get('/checkin/{participant}', [EventParticipantController::class, 'checkin'])
        ->name('site.participants.checkin');


/* rota team */
Route::get('/equipa', [TeamMemberController::class, 'index'])->name('site.team.index');
/* fim */







Route::get('/sobre', function () {
    return view('site.abouts.index');
})->name('sobre');

Route::get('/contacte', function () {
    return view('site.contacts.index');
})->name('contacte');






Route::get('/dash', [DashboardController::class, 'index'])->name('dash');

Auth::routes();
Route::get('/login', function () {
    return view('auth.login');
})->name('login');
