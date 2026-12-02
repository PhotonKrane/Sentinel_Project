<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\publico\HomeController;

Route::get('/', [HomeController::class,'index'])->name('publico.home');