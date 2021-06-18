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

/* Routes HEADER */
Route::get('/bo-groupe-mo/header/manage', [HeaderOngletController::class, 'manageTabs'])
    ->middleware(['auth'])->name('header-manage');
Route::get('/bo-groupe-mo/header/add', [HeaderOngletController::class, 'create'])
    ->middleware(['auth'])->name('add-tab');
Route::post('/bo-groupe-mo/header/add', [HeaderOngletController::class, 'show'])
    ->middleware(['auth'])->name('added-tab');
Route::get('/bo-groupe-mo/header/edit/{id}', [HeaderOngletController::class, 'edit'])
    ->middleware(['auth'])->name('edit-tab');
Route::put('/bo-groupe-mo/header/update/{id}', [HeaderOngletController::class, 'update'])
    ->middleware(['auth']);
Route::delete('/bo-groupe-mo/header/delete/{id}', [HeaderOngletController::class, 'destroy'])
    ->middleware(['auth'])->name('delete-tab');



require __DIR__.'/auth.php';
