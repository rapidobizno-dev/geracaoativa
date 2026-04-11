<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\EventParticipantController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\UserController;



/*
|--------------------------------------------------------------------------
| ROTAS ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::middleware([ 'role:admin'])->group(function () {

        /* Dashboard */
        Route::redirect('/dashboard', '/admin/dash');
        Route::get('/admin/dash', [DashboardController::class, 'index'])->name('admin.dash');



        });
            /* Rotas dos Utilzadores */
        Route::prefix('admin/users')->name('admin.')->group(function () {
            

            Route::get('listar/utilizadores', [UserController::class, 'index'])->name('users.list');
            Route::get('detalhes/utilizador/{user}', [UserController::class, 'show'])->name('users.show');
            Route::get('editar/utilizador/{user}', [UserController::class, 'edit'])->name('users.edit');
            Route::put('atualizar/utilizador/{user}', [UserController::class, 'update'])->name('users.update');
            Route::put('eliminar/utilizador/{user}', [UserController::class, 'destroy'])->name('users.destroy');
              Route::get('users/report', [UserController::class, 'reportPdf'])->name('users.report');


        });
        /* fim */

        /* POSIÇÕES */
        Route::prefix('admin/positions')->name('admin.positions.')->group(function () {
            Route::get('/listar', [PositionController::class, 'index'])->name('list');
            Route::get('/create', [PositionController::class, 'create'])->name('create');
            Route::post('/store', [PositionController::class, 'store'])->name('store');
            Route::get('/show/{position}', [PositionController::class, 'show'])->name('show');
            Route::get('/edit/{position}', [PositionController::class, 'edit'])->name('edit');
            Route::put('/update/{position}', [PositionController::class, 'update'])->name('update');
            Route::delete('/delete/{position}', [PositionController::class, 'destroy'])->name('destroy');
        });

        /* MEMBROS DA EQUIPE */
        Route::prefix('admin/teams')->name('admin.teams.')->group(function () {
            Route::get('/listar', [TeamMemberController::class, 'index'])->name('list');
            Route::get('/create', [TeamMemberController::class, 'create'])->name('create');
            Route::post('/store', [TeamMemberController::class, 'store'])->name('store');
            Route::get('/show/{teamMember}', [TeamMemberController::class, 'show'])->name('show');
            Route::get('/edit/{teamMember}', [TeamMemberController::class, 'edit'])->name('edit');
            Route::put('/update/{teamMember}', [TeamMemberController::class, 'update'])->name('update');
            Route::delete('/delete/{teamMember}', [TeamMemberController::class, 'destroy'])->name('destroy');
        });

        /* EVENTOS */
        Route::prefix('admin/events')->name('admin.events.')->group(function () {
            Route::get('/listar', [EventController::class, 'index'])->name('list');
            Route::get('/create', [EventController::class, 'create'])->name('create');
            Route::post('/store', [EventController::class, 'store'])->name('store');
            Route::get('/show/{event}', [EventController::class, 'show'])->name('show');
            Route::get('/edit/{event}', [EventController::class, 'edit'])->name('edit');
            Route::put('/update/{event}', [EventController::class, 'update'])->name('update');
            Route::delete('/delete/{event}', [EventController::class, 'destroy'])->name('destroy');
        });

        /* PARTICIPANTES */
        Route::prefix('admin/event-participants')->name('admin.participants.')->group(function () {
            Route::get('/', [EventParticipantController::class, 'index'])->name('list');
            Route::get('/{id}', [EventParticipantController::class, 'show'])->name('show');
            Route::delete('/{id}', [EventParticipantController::class, 'destroy'])->name('destroy');
        });

        /* GALERIA */
        Route::prefix('admin/galleries')->name('admin.galleries.')->group(function () {
            Route::get('listar/imagens', [GalleryController::class, 'index'])->name('list');
            Route::get('formulario/imagens', [GalleryController::class, 'create'])->name('create');
            Route::post('criar/imagens', [GalleryController::class, 'store'])->name('store');
            Route::get('detalhes/imagens/{gallery}', [GalleryController::class, 'show'])->name('show');
            Route::get('editar/imagens/{gallery}', [GalleryController::class, 'edit'])->name('edit');
            Route::put('atualizar/imagens/{gallery}', [GalleryController::class, 'update'])->name('update');
            Route::delete('eliminar/imagens/{gallery}', [GalleryController::class, 'destroy'])->name('destroy');

            // DELETE IMAGEM INDIVIDUAL
            Route::delete('delete-image/{image}', [GalleryController::class, 'deleteImage'])
                ->name('deleteImage');
        });
    });

