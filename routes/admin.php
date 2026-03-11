<?php

use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\EventParticipantController;
use Illuminate\Support\Facades\Route;



/* rotas de posição */
Route::prefix('admin/positions')->name('admin.positions.')->group(function () {
    Route::get('/listar', [PositionController::class, 'index'])->name('list'); // <--- só 'list'
    Route::get('/create', [PositionController::class, 'create'])->name('create');
    Route::post('/store', [PositionController::class, 'store'])->name('store');
    Route::get('/show/{position}', [PositionController::class, 'show'])->name('show');
    Route::get('/edit/{position}', [PositionController::class, 'edit'])->name('edit');
    Route::put('/update/{position}', [PositionController::class, 'update'])->name('update');
    Route::delete('/delete/{position}', [PositionController::class, 'destroy'])->name('destroy');
});

/* rotas de membros da equipe */
Route::prefix('admin/teams')->name('admin.teams.')->group(function () {
    Route::get('/listar', [TeamMemberController::class, 'index'])->name('list'); // <--- só 'list'
    Route::get('/create', [TeamMemberController::class, 'create'])->name('create');
    Route::post('/store', [TeamMemberController::class, 'store'])->name('store');
    Route::get('/show/{teamMember}', [TeamMemberController::class, 'show'])->name('show');
    Route::get('/edit/{teamMember}', [TeamMemberController::class, 'edit'])->name('edit');
    Route::put('/update/{teamMember}', [TeamMemberController::class, 'update'])->name('update');
    Route::delete('/delete/{teamMember}', [TeamMemberController::class, 'destroy'])->name('destroy');
});

/* Rotas de eventos */
Route::prefix('admin/events')->name('admin.events.')->group(function () {
    Route::get('/listar', [EventController::class, 'index'])->name('list'); // <--- só 'list'
    Route::get('/create', [EventController::class, 'create'])->name('create');
    Route::post('/store', [EventController::class, 'store'])->name('store');
    Route::get('/show/{event}', [EventController::class, 'show'])->name('show');
    Route::get('/edit/{event}', [EventController::class, 'edit'])->name('edit');
    Route::put('/update/{event}', [EventController::class, 'update'])->name('update');
    Route::delete('/delete/{event}', [EventController::class, 'destroy'])->name('destroy');
});

// Rotas de inscrições de eventos
    Route::prefix('event-participants')->name('admin.participants.')->group(function () {
        Route::get('/', [EventParticipantController::class, 'index'])->name('list');
        Route::get('/{id}', [EventParticipantController::class, 'show'])->name('show');
      
        Route::delete('/{id}', [EventParticipantController::class, 'destroy'])->name('destroy');
    });
