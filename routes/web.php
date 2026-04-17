<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortfolioController;

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::get('/', [PortfolioController::class, 'index']);

