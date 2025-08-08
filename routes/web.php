<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;

Route::get('/',[GameController::class,'index'])->name('home');
Route::get('/{id}',[GameController::class,'show'])->name('show');
