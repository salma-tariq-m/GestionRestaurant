<?php

use App\Http\Controllers\CategorieController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\PlatsController;
use App\Http\Controllers\ServeurController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::resource("categories",CategorieController::class);
Route::resource("plats",PlatsController::class);
Route::resource("commandes",CommandeController::class);
Route::resource("serveurs",ServeurController::class);