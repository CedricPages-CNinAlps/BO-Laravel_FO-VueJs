<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HeaderOngletController;

/*
|--------------------------------------------------------------------------
| Routes Front Office - Groupe MO
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('Home');
});

/* Routes d'appel des Controllers et de leurs fonctions */
Route::get('/ongletsList', [HeaderOngletController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Routes Back Office - Groupe MO avec authentification
|--------------------------------------------------------------------------
*/
Route::get('/bo-groupe-mo', function () {
    return view('welcome');
});

Route::get('/bo-groupe-mo/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';
