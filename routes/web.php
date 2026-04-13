<?php

use App\Http\Controllers\PanelController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PanelController::class, 'dashboard']);
Route::get('/dashboard', [PanelController::class, 'dashboard'])->name('dashboard');
Route::get('/tickets', [PanelController::class, 'tickets'])->name('tickets.index');
Route::get('/usuarios', [PanelController::class, 'usuarios'])->name('usuarios.index');
Route::get('/reportes', [PanelController::class, 'reportes'])->name('reportes.index');
