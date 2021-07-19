<?php

use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\FooterLogoController;
use App\Http\Controllers\FooterNetworkController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HeaderOngletController;
use App\Http\Controllers\AgenceController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ConstructionController;
use App\Http\Controllers\JumbotronController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ImageController;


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
Route::get('/agencesList', [AgenceController::class, 'index']);
Route::get('/activitiesList', [ActivityController::class, 'index']);
Route::get('/teamsList', [TeamController::class, 'index']);
Route::get('/employeesList', [EmployeeController::class, 'index']);
Route::get('/chantiersList', [ConstructionController::class, 'index']);
Route::get('/jumbotronsList', [JumbotronController::class, 'index']);
Route::get('/articlesList', [PostController::class, 'indexPost']);
Route::get('/footerItemsList', [FooterController::class, 'index']);
Route::get('/footerLogosList', [FooterLogoController::class, 'index']);
Route::get('/footerNetworksList', [FooterNetworkController::class, 'index']);
Route::get('/contentsList', [ContentController::class, 'index']);
Route::get('/productsList', [ProductController::class, 'index']);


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

/* Routes FOOTER */
Route::get('/bo-groupe-mo/footer/manage', [FooterController::class, 'manageItems'])
    ->middleware(['auth'])->name('footer-manage');

/*---- Ajout ----*/
Route::get('/bo-groupe-mo/footer/add', [FooterController::class, 'create'])
    ->middleware(['auth'])->name('add-item');
Route::post('/bo-groupe-mo/footer/add', [FooterController::class, 'show'])
    ->middleware(['auth'])->name('added-item');
Route::get('/bo-groupe-mo/footer-logo/add', [FooterLogoController::class, 'create'])
    ->middleware(['auth'])->name('add-logo');
Route::post('/bo-groupe-mo/footer-logo/add', [FooterLogoController::class, 'show'])
    ->middleware(['auth'])->name('added-logo');
Route::get('/bo-groupe-mo/footer-network/add', [FooterNetworkController::class, 'create'])
    ->middleware(['auth'])->name('add-network');
Route::post('/bo-groupe-mo/footer-network/add', [FooterNetworkController::class, 'show'])
    ->middleware(['auth'])->name('added-network');

/*---- Edition ----*/
Route::get('/bo-groupe-mo/footer/edit/{id}', [FooterController::class, 'edit'])
    ->middleware(['auth'])->name('edit-item');
Route::put('/bo-groupe-mo/footer/update/{id}', [FooterController::class, 'update'])
    ->middleware(['auth']);
Route::get('/bo-groupe-mo/footer-logo/edit/{id}', [FooterLogoController::class, 'edit'])
    ->middleware(['auth'])->name('edit-logo');
Route::put('/bo-groupe-mo/footer-logo/update/{id}', [FooterLogoController::class, 'update'])
    ->middleware(['auth']);
Route::get('/bo-groupe-mo/footer-network/edit/{id}', [FooterNetworkController::class, 'edit'])
    ->middleware(['auth'])->name('edit-network');
Route::put('/bo-groupe-mo/footer-network/update/{id}', [FooterNetworkController::class, 'update'])
    ->middleware(['auth']);

/*---- Suppression ----*/
Route::delete('/bo-groupe-mo/footer/delete/{id}', [FooterController::class, 'destroy'])
    ->middleware(['auth'])->name('delete-item');
Route::delete('/bo-groupe-mo/footer-logo/delete/{id}', [FooterController::class, 'destroyLogo'])
    ->middleware(['auth'])->name('delete-logo');
Route::delete('/bo-groupe-mo/footer-network/delete/{id}', [FooterController::class, 'destroyNetwork'])
    ->middleware(['auth'])->name('delete-logo');


/* Routes AGENCES */
Route::get('/bo-groupe-mo/agence/manage', [AgenceController::class, 'manageAgences'])
    ->middleware(['auth'])->name('agence-manage');
Route::get('/bo-groupe-mo/agence/add', [AgenceController::class, 'create'])
    ->middleware(['auth'])->name('add-agence');
Route::post('/bo-groupe-mo/agence/add', [AgenceController::class, 'show'])
    ->middleware(['auth'])->name('added-agence');
Route::get('/bo-groupe-mo/agence/edit/{id}', [AgenceController::class, 'edit'])
    ->middleware(['auth'])->name('edit-agence');
Route::put('/bo-groupe-mo/agence/update/{id}', [AgenceController::class, 'update'])
    ->middleware(['auth']);
Route::delete('/bo-groupe-mo/agence/delete/{id}', [AgenceController::class, 'destroy'])
    ->middleware(['auth'])->name('delete-agence');

/* Routes ACTIVITES */
Route::get('/bo-groupe-mo/activity/manage', [ActivityController::class, 'manageActivities'])
    ->middleware(['auth'])->name('activity-manage');
Route::get('/bo-groupe-mo/activity/add', [ActivityController::class, 'create'])
    ->middleware(['auth'])->name('add-activity');
Route::post('/bo-groupe-mo/activity/add', [ActivityController::class, 'show'])
    ->middleware(['auth'])->name('added-activity');
Route::get('/bo-groupe-mo/activity/edit/{id}', [ActivityController::class, 'edit'])
    ->middleware(['auth'])->name('edit-activity');
Route::put('/bo-groupe-mo/activity/update/{id}', [ActivityController::class, 'update'])
    ->middleware(['auth']);
Route::delete('/bo-groupe-mo/activity/delete/{id}', [ActivityController::class, 'destroy'])
    ->middleware(['auth'])->name('delete-activity');

/* Routes TEAMS */
Route::get('/bo-groupe-mo/team/manage', [TeamController::class, 'manageTeams'])
    ->middleware(['auth'])->name('teams-manage');
Route::get('/bo-groupe-mo/team/add', [TeamController::class, 'create'])
    ->middleware(['auth'])->name('add-team');
Route::post('/bo-groupe-mo/team/add', [TeamController::class, 'show'])
    ->middleware(['auth'])->name('added-team');
Route::get('/bo-groupe-mo/team/edit/{id}', [TeamController::class, 'edit'])
    ->middleware(['auth'])->name('edit-team');
Route::put('/bo-groupe-mo/team/update/{id}', [TeamController::class, 'update'])
    ->middleware(['auth']);
Route::delete('/bo-groupe-mo/team/delete/{id}', [TeamController::class, 'destroy'])
    ->middleware(['auth'])->name('delete-team');

/* Routes EMPLOYEES */

Route::get('/bo-groupe-mo/employee/add', [EmployeeController::class, 'create'])
    ->middleware(['auth'])->name('add-employee');
Route::post('/bo-groupe-mo/employee/add', [EmployeeController::class, 'show'])
    ->middleware(['auth'])->name('added-employee');
Route::get('/bo-groupe-mo/employee/edit/{id}', [EmployeeController::class, 'edit'])
    ->middleware(['auth'])->name('edit-employee');
Route::put('/bo-groupe-mo/employee/update/{id}', [EmployeeController::class, 'update'])
    ->middleware(['auth']);
Route::delete('/bo-groupe-mo/employee/delete/{id}', [TeamController::class, 'destroyEmployee'])
    ->middleware(['auth'])->name('delete-employee');

/* Routes CHANTIERS */
Route::get('/bo-groupe-mo/chantier/manage', [ConstructionController::class, 'manageChantiers'])
    ->middleware(['auth'])->name('chantiers-manage');
Route::get('/bo-groupe-mo/chantier/add', [ConstructionController::class, 'create'])
    ->middleware(['auth'])->name('add-chantier');
Route::post('/bo-groupe-mo/chantier/add', [ConstructionController::class, 'show'])
    ->middleware(['auth'])->name('added-chantier');
Route::get('/bo-groupe-mo/chantier/edit/{id}', [ConstructionController::class, 'edit'])
    ->middleware(['auth'])->name('edit-chantier');
Route::put('/bo-groupe-mo/chantier/update/{id}', [ConstructionController::class, 'update'])
    ->middleware(['auth']);
Route::delete('/bo-groupe-mo/chantier/delete/{id}', [ConstructionController::class, 'destroy'])
    ->middleware(['auth'])->name('delete-chantier');

/* Routes JUMBOTRON */
Route::get('/bo-groupe-mo/jumbotron/manage', [JumbotronController::class, 'manageJumbotrons'])
    ->middleware(['auth'])->name('jumbotrons-manage');
Route::get('/bo-groupe-mo/jumbotron/add', [JumbotronController::class, 'create'])
    ->middleware(['auth'])->name('add-jumbotron');
Route::post('/bo-groupe-mo/jumbotron/add', [JumbotronController::class, 'show'])
    ->middleware(['auth'])->name('added-jumbotron');
Route::get('/bo-groupe-mo/jumbotron/edit/{id}', [JumbotronController::class, 'edit'])
    ->middleware(['auth'])->name('edit-jumbotron');
Route::put('/bo-groupe-mo/jumbotron/update/{id}', [JumbotronController::class, 'update'])
    ->middleware(['auth']);
Route::delete('/bo-groupe-mo/jumbotron/delete/{id}', [JumbotronController::class, 'destroy'])
    ->middleware(['auth'])->name('delete-jumbotron');

/* Routes ARTICLE + ATTACHMENTS */
Route::get('/bo-groupe-mo/posts/manage', [PostController::class, 'managePosts'])
    ->middleware(['auth'])->name('posts-manage');
Route::get('/bo-groupe-mo/posts/add', [PostController::class, 'createPost'])
    ->middleware(['auth'])->name('add-post');
Route::post('/bo-groupe-mo/posts/add', [PostController::class, 'showPost'])
    ->middleware(['auth'])->name('added-article');
Route::get('/bo-groupe-mo/posts/edit/{id}', [PostController::class, 'editPost'])
    ->middleware(['auth'])->name('edit-post');
Route::put('/bo-groupe-mo/posts/update/{id}', [PostController::class, 'updatePost'])
    ->middleware(['auth']);
Route::delete('/bo-groupe-mo/posts/delete/{id}', [PostController::class, 'destroyPost'])
    ->middleware(['auth'])->name('delete-post');

//------------------------//
Route::post('/bo-groupe-mo/posts/attachments', [AttachmentController::class,'store'])
    ->middleware(['auth'])->name('attachments.store');
//Route::resource('/bo-groupe-mo/posts', PostController::class);

/* Routes CONTENT */
Route::get('/bo-groupe-mo/content/manage', [ContentController::class, 'manageContents'])
    ->middleware(['auth'])->name('contents-manage');
Route::get('/bo-groupe-mo/content/add', [ContentController::class, 'create'])
    ->middleware(['auth'])->name('add-content');
Route::post('/bo-groupe-mo/content/add', [ContentController::class, 'show'])
    ->middleware(['auth'])->name('added-content');
Route::get('/bo-groupe-mo/content/edit/{id}', [ContentController::class, 'edit'])
    ->middleware(['auth'])->name('edit-content');
Route::put('/bo-groupe-mo/content/update/{id}', [ContentController::class, 'update'])
    ->middleware(['auth']);
Route::delete('/bo-groupe-mo/content/delete/{id}', [ContentController::class, 'destroy'])
    ->middleware(['auth'])->name('delete-content');

/* Routes PRODUCT */
Route::get('/bo-groupe-mo/product/manage', [ProductController::class, 'manageProducts'])
    ->middleware(['auth'])->name('products-manage');
Route::get('/bo-groupe-mo/product/add', [ProductController::class, 'create'])
    ->middleware(['auth'])->name('add-product');
Route::post('/bo-groupe-mo/product/add', [ProductController::class, 'show'])
    ->middleware(['auth'])->name('added-product');
Route::get('/bo-groupe-mo/product/edit/{id}', [ProductController::class, 'edit'])
    ->middleware(['auth'])->name('edit-product');
Route::put('/bo-groupe-mo/product/update/{id}', [ProductController::class, 'update'])
    ->middleware(['auth']);
Route::delete('/bo-groupe-mo/product/delete/{id}', [ProductController::class, 'destroy'])
    ->middleware(['auth'])->name('delete-product');

/* Routes USERS */
Route::get('/bo-groupe-mo/user/manage', [UserController::class, 'manageUsers'])
    ->middleware(['auth'])->name('users-manage');

Route::delete('/bo-groupe-mo/user/delete/{id}', [UserController::class, 'destroy'])
    ->middleware(['auth'])->name('delete-user');

/* Routes IMPORT IMAGE */
Route::get('/bo-groupe-mo/image/manage', [ImageController::class, 'manageImages'])
    ->middleware(['auth'])->name('images-manage');
Route::middleware ('auth')->group (function () {
    Route::resource ('/bo-groupe-mo/image', ImageController::class, [
        'only' => ['create', 'store', 'update/{id}']
    ]);
});
//Route::get('/bo-groupe-mo/image/add', [ImageController::class, 'create'])
//    ->middleware(['auth'])->name('add-product');
//Route::post('/bo-groupe-mo/image/add', [ImageController::class, 'show'])
//    ->middleware(['auth'])->name('added-product');
//Route::get('/bo-groupe-mo/image/edit/{id}', [ProductController::class, 'edit'])
//    ->middleware(['auth'])->name('edit-product');
//Route::put('/bo-groupe-mo/image/update/{id}', [ProductController::class, 'update'])
//    ->middleware(['auth']);
Route::delete('/bo-groupe-mo/image/delete/{id}', [ImageController::class, 'destroy'])
    ->middleware(['auth'])->name('delete-image');



require __DIR__.'/auth.php';
