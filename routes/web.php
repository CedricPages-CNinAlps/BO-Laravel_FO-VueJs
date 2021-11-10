<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AgenceController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\ConstructionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\FooterLogoController;
use App\Http\Controllers\FooterNetworkController;
use App\Http\Controllers\HeaderOngletController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IconsController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\JumbotronController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TransController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Force le maintient du HTTPS
|--------------------------------------------------------------------------
*/
if (App::environment('production') || App::environment('staging')) {
    URL::forceScheme('https');
}

require __DIR__.'/auth.php';

Route::get('/trans', TransController::class);

Route::get('/icons', IconsController::class);

/*
Route::prefix('order')
    ->name('order.')
    ->group(function () {
        Route::get('{order_id}', [OrderController::class, 'show'])->name('home');
    });
*/
/*
|--------------------------------------------------------------------------
| Routes Front Office - Groupe MO
|--------------------------------------------------------------------------
*/
Route::get('/', HomeController::class)->middleware(['auth'])->name('home');
//Route::get('/', function () {
//    dd('here');
//    return view('home');
//})->name('home');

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

/* ROUTE POUR L'ENVOI DE MAIL DEPUIS LE FRONT */
Route::post('/submit', [ContactController::class, 'submit']);

//Route::get('/mail', function () {
//    return view('templatesMails.contact');
//});

/*
|--------------------------------------------------------------------------
| Routes Back Office - Groupe MO avec authentification
|--------------------------------------------------------------------------
*/
Route::prefix('/bo-groupe-mo')
    //->name('admin.')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/', function () {
            return view('welcome');
        });

        Route::get('dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        /* Routes HEADER */
        Route::prefix('header')
            ->group(function () {
                Route::get('manage', [HeaderOngletController::class, 'manageTabs'])
                    ->name('header-manage');
                Route::get('add', [HeaderOngletController::class, 'create'])
                    ->name('add-tab');
                Route::post('add', [HeaderOngletController::class, 'show'])
                    ->name('added-tab');
                Route::get('edit/{id}', [HeaderOngletController::class, 'edit'])
                    ->name('edit-tab');
                Route::put('update/{id}', [HeaderOngletController::class, 'update']);
                Route::delete('delete/{id}', [HeaderOngletController::class, 'destroy'])
                    ->name('delete-tab');
            });

        /* Routes FOOTER */
        Route::get('footer/manage', [FooterController::class, 'manageItems'])
            ->name('footer-manage');

        /*---- Ajout ----*/
        Route::get('footer/add', [FooterController::class, 'create'])
            ->name('add-item');
        Route::post('footer/add', [FooterController::class, 'show'])
            ->name('added-item');
        Route::get('footer-logo/add', [FooterLogoController::class, 'create'])
            ->name('add-logo');
        Route::post('footer-logo/add', [FooterLogoController::class, 'show'])
            ->name('added-logo');
        Route::get('footer-network/add', [FooterNetworkController::class, 'create'])
            ->name('add-network');
        Route::post('footer-network/add', [FooterNetworkController::class, 'show'])
            ->name('added-network');

        /*---- Edition ----*/
        Route::get('footer/edit/{id}', [FooterController::class, 'edit'])
            ->name('edit-item');
        Route::put('footer/update/{id}', [FooterController::class, 'update']);
        Route::get('footer-logo/edit/{id}', [FooterLogoController::class, 'edit'])
            ->name('edit-logo');
        Route::put('footer-logo/update/{id}', [FooterLogoController::class, 'update']);
        Route::get('footer-network/edit/{id}', [FooterNetworkController::class, 'edit'])
            ->name('edit-network');
        Route::put('footer-network/update/{id}', [FooterNetworkController::class, 'update']);

        /*---- Suppression ----*/
        Route::delete('footer/delete/{id}', [FooterController::class, 'destroy'])
            ->name('delete-item');
        Route::delete('footer-logo/delete/{id}', [FooterController::class, 'destroyLogo'])
            ->name('delete-logo');
        Route::delete('footer-network/delete/{id}', [FooterController::class, 'destroyNetwork'])
            ->name('delete-network');

        /* Routes AGENCES */
        Route::get('agence/manage', [AgenceController::class, 'manageAgences'])
            ->name('agence-manage');
        Route::get('agence/add', [AgenceController::class, 'create'])
            ->name('add-agence');
        Route::post('agence/add', [AgenceController::class, 'show'])
            ->name('added-agence');
        Route::get('agence/edit/{id}', [AgenceController::class, 'edit'])
            ->name('edit-agence');
        Route::put('agence/update/{id}', [AgenceController::class, 'update']);
        Route::delete('agence/delete/{id}', [AgenceController::class, 'destroy'])
            ->name('delete-agence');

        /* Routes ACTIVITES */
        Route::get('activity/manage', [ActivityController::class, 'manageActivities'])
            ->name('activity-manage');
        Route::get('activity/add', [ActivityController::class, 'create'])
            ->name('add-activity');
        Route::post('activity/add', [ActivityController::class, 'show'])
            ->name('added-activity');
        Route::get('activity/edit/{id}', [ActivityController::class, 'edit'])
            ->name('edit-activity');
        Route::put('activity/update/{id}', [ActivityController::class, 'update']);
        Route::delete('activity/delete/{id}', [ActivityController::class, 'destroy'])
            ->name('delete-activity');

        /* Routes TEAMS */
        Route::get('team/manage', [TeamController::class, 'manageTeams'])
            ->name('teams-manage');
        Route::get('team/add', [TeamController::class, 'create'])
            ->name('add-team');
        Route::post('team/add', [TeamController::class, 'show'])
            ->name('added-team');
        Route::get('team/edit/{id}', [TeamController::class, 'edit'])
            ->name('edit-team');
        Route::put('team/update/{id}', [TeamController::class, 'update']);
        Route::delete('team/delete/{id}', [TeamController::class, 'destroy'])
            ->name('delete-team');

        /* Routes EMPLOYEES */

        Route::get('employee/add', [EmployeeController::class, 'create'])
            ->name('add-employee');
        Route::post('employee/add', [EmployeeController::class, 'show'])
            ->name('added-employee');
        Route::get('employee/edit/{id}', [EmployeeController::class, 'edit'])
            ->name('edit-employee');
        Route::put('employee/update/{id}', [EmployeeController::class, 'update']);
        Route::delete('employee/delete/{id}', [TeamController::class, 'destroyEmployee'])
            ->name('delete-employee');

        /* Routes CHANTIERS */
        Route::get('chantier/manage', [ConstructionController::class, 'manageChantiers'])
            ->name('chantiers-manage');
        Route::get('chantier/add', [ConstructionController::class, 'create'])
            ->name('add-chantier');
        Route::post('chantier/add', [ConstructionController::class, 'show'])
            ->name('added-chantier');
        Route::get('chantier/edit/{id}', [ConstructionController::class, 'edit'])
            ->name('edit-chantier');
        Route::put('chantier/update/{id}', [ConstructionController::class, 'update']);
        Route::delete('chantier/delete/{id}', [ConstructionController::class, 'destroy'])
            ->name('delete-chantier');

        /* Routes JUMBOTRON */
        Route::get('jumbotron/manage', [JumbotronController::class, 'manageJumbotrons'])
            ->name('jumbotrons-manage');
        Route::get('jumbotron/add', [JumbotronController::class, 'create'])
            ->name('add-jumbotron');
        Route::post('jumbotron/add', [JumbotronController::class, 'show'])
            ->name('added-jumbotron');
        Route::get('jumbotron/edit/{id}', [JumbotronController::class, 'edit'])
            ->name('edit-jumbotron');
        Route::put('jumbotron/update/{id}', [JumbotronController::class, 'update']);
        Route::delete('jumbotron/delete/{id}', [JumbotronController::class, 'destroy'])
            ->name('delete-jumbotron');

        /* Routes ARTICLE + ATTACHMENTS */
        Route::get('posts/manage', [PostController::class, 'managePosts'])
            ->name('posts-manage');
        Route::get('posts/add', [PostController::class, 'createPost'])
            ->name('add-post');
        Route::post('posts/add', [PostController::class, 'showPost'])
            ->name('added-article');
        Route::get('posts/edit/{id}', [PostController::class, 'editPost'])
            ->name('edit-post');
        Route::put('posts/update/{id}', [PostController::class, 'updatePost']);
        Route::delete('posts/delete/{id}', [PostController::class, 'destroyPost'])
            ->name('delete-post');

        //------------------------//
        Route::post('posts/attachments', [AttachmentController::class, 'store'])
            ->name('attachments.store');
        //Route::resource('posts', PostController::class);

        /* Routes CONTENT */
        Route::get('content/manage', [ContentController::class, 'manageContents'])
            ->name('contents-manage');
        Route::get('content/add', [ContentController::class, 'create'])
            ->name('add-content');
        Route::post('content/add', [ContentController::class, 'show'])
            ->name('added-content');
        Route::get('content/edit/{id}', [ContentController::class, 'edit'])
            ->name('edit-content');
        Route::put('content/update/{id}', [ContentController::class, 'update']);
        Route::delete('content/delete/{id}', [ContentController::class, 'destroy'])
            ->name('delete-content');

        /* Routes PRODUCT */
        Route::get('product/manage', [ProductController::class, 'manageProducts'])
            ->name('products-manage');
        Route::get('product/add', [ProductController::class, 'create'])
            ->name('add-product');
        Route::post('product/add', [ProductController::class, 'show'])
            ->name('added-product');
        Route::get('product/edit/{id}', [ProductController::class, 'edit'])
            ->name('edit-product');
        Route::put('product/update/{id}', [ProductController::class, 'update']);
        Route::delete('product/delete/{id}', [ProductController::class, 'destroy'])
            ->name('delete-product');

        /* Routes USERS */
        Route::get('user/manage', [UserController::class, 'manageUsers'])
            ->name('users-manage');

        Route::delete('user/delete/{id}', [UserController::class, 'destroy'])
            ->name('delete-user');

        /* Routes IMPORT IMAGE */
        Route::get('image/manage', [ImageController::class, 'manageImages'])
            ->name('images-manage');
        Route::middleware('auth')->group(function () {
            Route::resource('image', ImageController::class, [
                'only' => ['create', 'store'],
            ]);
        });
        Route::delete('image/delete/{id}', [ImageController::class, 'destroy'])
            ->name('delete-image');
    });
