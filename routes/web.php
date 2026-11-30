<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Auth\DeuxFacteursController;
use App\Http\Controllers\AgenceController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ConstructionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactSaveController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\FooterLogoController;
use App\Http\Controllers\FooterNetworkController;
use App\Http\Controllers\HeaderOngletController;
use App\Http\Controllers\HistoriqueController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IconsController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\JumbotronController;
use App\Http\Controllers\LimitController;
use App\Http\Controllers\PageLegaleController;
use App\Http\Controllers\PictureController;
use App\Http\Controllers\PillarController;
use App\Http\Controllers\RedirectionController;
use App\Http\Controllers\ReglageController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SitemapsController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ServicesContactsController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TexteController;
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

require __DIR__ . '/auth.php';

/* S10 (Refonte-BO, B7) : double authentification, hors du préfixe du BO (le middleware « compte » y renvoie) */
Route::middleware('auth')->group(function () {
    Route::get('deux-facteurs', [DeuxFacteursController::class, 'demander'])->name('deux-facteurs');
    Route::post('deux-facteurs', [DeuxFacteursController::class, 'verifier'])->middleware('throttle:10,1');
    Route::get('deux-facteurs/activer', [DeuxFacteursController::class, 'activer'])->name('deux-facteurs-activer');
    Route::post('deux-facteurs/activer', [DeuxFacteursController::class, 'confirmer'])->middleware('throttle:10,1');
    Route::post('deux-facteurs/desactiver', [DeuxFacteursController::class, 'desactiver'])->middleware('throttle:10,1')->name('deux-facteurs-desactiver');
});

Route::get('/trans', TransController::class);

Route::get('/icons', IconsController::class);

/*
|--------------------------------------------------------------------------
| Routes Back Office - Groupe MO avec authentification
|--------------------------------------------------------------------------
*/
Route::prefix('bo-groupe-mo')
    ->middleware(['auth', 'compte', 'bo.role'])
    ->group(function () {
        Route::redirect('/', '/bo-groupe-mo/dashboard');
        Route::get('dashboard', DashboardController::class)->name('dashboard'); // Refonte-BO (B1)

        // B6 : envoi d'images de TinyMCE, une seule route pour tous les modules (elle était déclarée 4 à 6 fois).
        Route::post('attachments', [AttachmentController::class, 'store'])
            ->name('attachments.store');

        /* Routes HEADER */
        Route::prefix('header')
            ->group(function () {
                Route::get('manage', [HeaderOngletController::class, 'manageTabs'])
                    ->name('header-manage');
                Route::get('add', [HeaderOngletController::class, 'create'])
                    ->name('add-tab');
                Route::post('add', [HeaderOngletController::class, 'store'])
                    ->name('added-tab');
                Route::put('manage-update/{id}', [HeaderOngletController::class, 'manageUpdate']);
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
        Route::post('footer/add', [FooterController::class, 'store'])
            ->name('added-item');
        Route::get('footer-logo/add', [FooterLogoController::class, 'create'])
            ->name('add-logo');
        Route::post('footer-logo/add', [FooterLogoController::class, 'store'])
            ->name('added-logo');
        Route::get('footer-network/add', [FooterNetworkController::class, 'create'])
            ->name('add-network');
        Route::post('footer-network/add', [FooterNetworkController::class, 'store'])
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
        Route::prefix('agence')
            ->group(function () {
                Route::get('manage', [AgenceController::class, 'manageAgences'])
                    ->name('agence-manage');
                Route::get('add', [AgenceController::class, 'create'])
                    ->name('add-agence');
                Route::post('add', [AgenceController::class, 'store'])
                    ->name('added-agence');
                Route::get('edit/{id}', [AgenceController::class, 'edit'])
                    ->name('edit-agence');
                Route::put('update/{id}', [AgenceController::class, 'update']);
                Route::delete('delete/{id}', [AgenceController::class, 'destroy'])
                    ->name('delete-agence');
            });

        /* Routes ACTIVITES */
        Route::prefix('activity')
            ->group(function () {
                Route::get('manage', [ActivityController::class, 'manageActivities'])
                    ->name('activity-manage');
                Route::get('add', [ActivityController::class, 'create'])
                    ->name('add-activity');
//                Route::post('add/{activity}', [ActivityController::class, 'show'])
//                    ->name('added-activity');
                Route::post('add', [ActivityController::class, 'store'])
                    ->name('added-activity');
                Route::put('manage-update/{id}', [ActivityController::class, 'manageUpdate']);
                Route::get('edit/{id}', [ActivityController::class, 'edit'])
                    ->name('edit-activity');
                Route::put('update/{id}', [ActivityController::class, 'update']);
                Route::get('show/{id}', [ActivityController::class, 'show']);
                Route::delete('delete/{id}', [ActivityController::class, 'destroy'])
                    ->name('delete-activity');

                //------------------------//
            });

        /* Routes PILIERS */
        Route::prefix('pillar')
            ->group(function () {
                Route::get('manage', [PillarController::class, 'managePillars'])
                    ->name('pillars-manage');
                Route::get('add', [PillarController::class, 'create'])
                    ->name('add-pillar');
                Route::post('add', [PillarController::class, 'store'])
                    ->name('added-pillar');
                Route::put('manage-update/{id}', [PillarController::class, 'manageUpdate']);
                Route::get('edit/{id}', [PillarController::class, 'edit'])
                    ->name('edit-pillar');
                Route::put('update/{id}', [PillarController::class, 'update']);
                Route::get('show/{id}', [PillarController::class, 'show']);
                Route::delete('delete/{id}', [PillarController::class, 'destroy'])
                    ->name('delete-pillar');

                //------------------------//
            });

        /* Routes TEAMS */
        Route::prefix('team')
            ->group(function () {
                Route::get('manage', [TeamController::class, 'manageTeams'])
                    ->name('teams-manage');
                Route::get('add', [TeamController::class, 'create'])
                    ->name('add-team');
                Route::post('add', [TeamController::class, 'store'])
                    ->name('added-team');
                Route::put('manage-update/{id}', [TeamController::class, 'manageUpdate']);
                Route::get('edit/{id}', [TeamController::class, 'edit'])
                    ->name('edit-team');
                Route::put('update/{id}', [TeamController::class, 'update']);
                Route::delete('delete/{id}', [TeamController::class, 'destroy'])
                    ->name('delete-team');
            });

        /* Routes EMPLOYEES */
        Route::prefix('employee')
            ->group(function () {
                Route::get('manage', [EmployeeController::class, 'manageEmployees'])
                    ->name('employees-manage');
                Route::get('add', [EmployeeController::class, 'create'])
                    ->name('add-employee');
                Route::post('add', [EmployeeController::class, 'store'])
                    ->name('added-employee');
                Route::put('manage-update/{id}', [EmployeeController::class, 'manageUpdate']);
                Route::get('edit/{id}', [EmployeeController::class, 'edit'])
                    ->name('edit-employee');
                Route::put('update/{id}', [EmployeeController::class, 'update']);
                Route::delete('delete/{id}', [TeamController::class, 'destroyEmployee'])
                    ->name('delete-employee');
            });

        /* Routes CHANTIERS */
        Route::prefix('chantier')
            ->group(function () {
                Route::get('manage', [ConstructionController::class, 'manageChantiers'])
                    ->name('chantiers-manage');
                Route::get('add', [ConstructionController::class, 'create'])
                    ->name('add-chantier');
                Route::post('add', [ConstructionController::class, 'store'])
                    ->name('added-chantier');
                Route::get('edit/{id}', [ConstructionController::class, 'edit'])
                    ->name('edit-chantier');
                Route::put('update/{id}', [ConstructionController::class, 'update']);
                Route::delete('delete/{id}', [ConstructionController::class, 'destroy'])
                    ->name('delete-chantier');
            });

        /* Routes JUMBOTRON */
        Route::prefix('jumbotron')
            ->group(function () {
                Route::get('manage', [JumbotronController::class, 'manageJumbotrons'])
                    ->name('jumbotrons-manage');
                Route::get('add', [JumbotronController::class, 'create'])
                    ->name('add-jumbotron');
                Route::post('add', [JumbotronController::class, 'store'])
                    ->name('added-jumbotron');
                Route::get('edit/{id}', [JumbotronController::class, 'edit'])
                    ->name('edit-jumbotron');
                Route::put('update/{id}', [JumbotronController::class, 'update']);
                Route::get('show/{id}', [JumbotronController::class, 'show']);
                Route::delete('delete/{id}', [JumbotronController::class, 'destroy'])
                    ->name('delete-jumbotron');
            });

        /* Routes ARTICLE + ATTACHMENTS */
        Route::prefix('posts')
            ->group(function () {
                Route::get('manage', [PostController::class, 'managePosts'])
                    ->name('posts-manage');
                Route::get('add', [PostController::class, 'create'])
                    ->name('add-post');
                Route::post('add', [PostController::class, 'store'])
                    ->name('added-article');
                Route::put('manage-update/{id}', [PostController::class, 'manageUpdate']);
                Route::get('edit/{id}', [PostController::class, 'edit'])
                    ->name('edit-post');
                Route::put('update/{id}', [PostController::class, 'update']);
                Route::get('show/{id}', [PostController::class, 'show']);
                Route::delete('delete/{id}', [PostController::class, 'destroy'])
                    ->name('delete-post');
                Route::put('post-update/{id}', [LimitController::class, 'limitValueUpdate'])->defaults('back', 'posts-manage');

                //------------------------//
            });

        //Route::resource('posts', PostController::class);

        /* Routes CONTENT */
        Route::prefix('content')
            ->group(function () {
                Route::get('manage', [ContentController::class, 'manageContents'])
                    ->name('contents-manage');
                Route::get('add', [ContentController::class, 'create'])
                    ->name('add-content');
                Route::post('add/{content}', [ContentController::class, 'store'])
                    ->name('added-content');
                Route::put('manage-update/{id}', [ContentController::class, 'manageUpdate']);
                Route::get('edit/{id}', [ContentController::class, 'edit'])
                    ->name('edit-content');
                Route::put('update/{id}', [ContentController::class, 'update']);
                Route::get('show/{id}', [ContentController::class, 'show']);
                Route::delete('delete/{id}', [ContentController::class, 'destroy'])
                    ->name('delete-content');
//
                //------------------------//
            });

        /* Routes PRODUCT */
        Route::prefix('product')
            ->group(function () {
                Route::get('manage', [ProductController::class, 'manageProducts'])
                    ->name('products-manage');
                Route::get('add', [ProductController::class, 'create'])
                    ->name('add-product');
                Route::post('add', [ProductController::class, 'store'])
                    ->name('added-product');
                Route::put('manage-update/{id}', [ProductController::class, 'manageUpdate']);
                Route::get('edit/{id}', [ProductController::class, 'edit'])
                    ->name('edit-product');
                Route::put('update/{id}', [ProductController::class, 'update']);
                Route::get('show/{id}', [ProductController::class, 'show']);
                Route::delete('delete/{id}', [ProductController::class, 'destroy'])
                    ->name('delete-product');
                Route::put('product-update/{id}', [LimitController::class, 'limitValueUpdate'])->defaults('back', 'products-manage');

            });

        /* Routes BRAND */
        Route::prefix('brand')
            ->group(function () {
                Route::get('manage', [BrandController::class, 'manageBrands'])
                    ->name('brands-manage');
                Route::get('add', [BrandController::class, 'create'])
                    ->name('add-brand');
                Route::post('add', [BrandController::class, 'store'])
                    ->name('added-brand');
                Route::put('manage-update/{id}', [BrandController::class, 'manageUpdate']);
                Route::get('edit/{id}', [BrandController::class, 'edit'])
                    ->name('edit-brand');
                Route::put('update/{id}', [BrandController::class, 'update']);
                Route::get('show/{id}', [BrandController::class, 'show']);
                Route::delete('delete/{id}', [BrandController::class, 'destroy'])
                    ->name('delete-brand');
                Route::put('brand-update/{id}', [LimitController::class, 'limitValueUpdate'])->defaults('back', 'brands-manage');

            });

        /* Routes USERS */
        Route::prefix('user')
            ->group(function () {
                Route::get('manage', [UserController::class, 'manageUsers'])
                    ->name('users-manage');

                // S6 : mot de passe redemandé (3 h) avant de modifier un compte, pour qu'une session volée ne suffise pas
                Route::get('edit/{id}', [UserController::class, 'edit'])
                    ->middleware('password.confirm')->name('edit-user');
                Route::put('update/{id}', [UserController::class, 'update'])->middleware('password.confirm');

                Route::put('manage-update/{id}', [UserController::class, 'manageUpdate']);

                // Refonte-BO (B7) : invitation par email (la personne choisit son mot de passe), lien de réinitialisation,
                // désactivation, réinitialisation de la double authentification
                Route::post('add', [UserController::class, 'store'])->name('user-add');
                Route::post('lien/{id}', [UserController::class, 'envoyerLien'])->name('user-lien');
                Route::post('actif/{id}', [UserController::class, 'basculerActif'])->name('user-actif');
                Route::post('deux-facteurs/{id}', [UserController::class, 'reinitialiserDeuxFacteurs'])->name('user-deux-facteurs');

                Route::get('edit-my-information/{id}', [UserController::class, 'editPersonnal'])
                    ->middleware('password.confirm')->name('edit-my-information');
                Route::put('update-my-information/{id}', [UserController::class, 'updatePersonnal'])->middleware('password.confirm');

                Route::delete('delete/{id}', [UserController::class, 'destroy'])
                    ->name('delete-user');
            });

        /* Routes IMPORT IMAGE */
        Route::resource('pictures', PictureController::class)->except(['show']); // pas de page détail : la méthode show n'existe pas (erreur 500)
        Route::put('pictures/manage-update/{id}', [PictureController::class, 'manageUpdate']);

        /* Routes IMPORT VIDEO */
        Route::resource('videos', VideoController::class)->except(['show']); // pas de page détail : la méthode show n'existe pas (erreur 500)
        Route::put('videos/manage-update/{id}', [VideoController::class, 'manageUpdate']);

        /* Routes ServicesContact */
        Route::prefix('servicescontacts')
            ->group(function () {
                Route::get('manage', [ServicesContactsController::class, 'manageServicesContacts'])
                    ->name('servicescontacts-manage');
                Route::get('add', [ServicesContactsController::class, 'create'])
                    ->name('add-servicescontacts');
                Route::post('add', [ServicesContactsController::class, 'store'])
                    ->name('added-servicescontacts');
                Route::get('edit/{id}', [ServicesContactsController::class, 'edit'])
                    ->name('edit-servicescontacts');
                Route::put('update/{id}', [ServicesContactsController::class, 'update']);
                Route::delete('delete/{id}', [ServicesContactsController::class, 'destroy'])
                    ->name('delete-servicescontacts');
            });

        Route::prefix('contactsaved')
            ->group(function () {
                Route::get('manage', [ContactSaveController::class, 'manageContactsSaved'])
                    ->name('archives-manage');
                Route::get('show/{id}', [ContactSaveController::class, 'show'])
                    ->name('show-archive');
                Route::get('file/{id}', [ContactSaveController::class, 'file'])
                    ->name('file-archive');
                Route::get('export', [ContactSaveController::class, 'export'])
                    ->name('archives-export'); // Refonte-BO (B6) : CSV des messages visibles par le rôle
                Route::delete('delete/{id}', [ContactSaveController::class, 'destroy'])
                    ->name('delete-archive');
            });

        Route::prefix('home-page')
            ->group(function () {
                Route::get('manage', [LimitController::class, 'manageLimits'])
                    ->name('homepage-manage');
                Route::put('manage-update/{id}', [LimitController::class, 'manageUpdate']);
                Route::put('manage-update-visibility/{id}', [LimitController::class, 'manageUpdateVisibility']);
                Route::get('edit/{id}', [LimitController::class, 'edit'])
                    ->name('edit-homepage');
                Route::put('update/{id}', [LimitController::class, 'update']);
                Route::put('product-update/{id}', [LimitController::class, 'limitValueUpdate'])->defaults('back', 'homepage-manage');
                Route::put('brand-update/{id}', [LimitController::class, 'limitValueUpdate'])->defaults('back', 'homepage-manage');
                Route::put('post-update/{id}', [LimitController::class, 'limitValueUpdate'])->defaults('back', 'homepage-manage');
            });

        /* Historique des modifications (Refonte-BO, B8) */
        Route::get('historique', [HistoriqueController::class, 'index'])->name('historique');
        Route::post('historique/restaurer/{id}', [HistoriqueController::class, 'restaurer'])->name('historique-restaurer');

        /* Formulaires et destinataires (Refonte-BO, B6) ; réglages généraux, maintenance, cache (B9) */
        Route::get('destinataires', [ReglageController::class, 'destinataires'])->name('destinataires-edit');
        Route::put('destinataires', [ReglageController::class, 'updateDestinataires'])->name('destinataires-update');
        Route::get('reglages', [ReglageController::class, 'generaux'])->name('reglages-edit');
        Route::put('reglages', [ReglageController::class, 'updateGeneraux'])->name('reglages-update');
        Route::post('reglages/maintenance', [ReglageController::class, 'maintenance'])->name('reglages-maintenance');
        Route::post('reglages/cache', [ReglageController::class, 'viderCache'])->name('reglages-cache');

        /* Redirections 301 (Refonte-BO, B5) */
        Route::get('redirections/manage', [RedirectionController::class, 'index'])->name('redirections-manage');
        Route::post('redirections/add', [RedirectionController::class, 'store'])->name('redirections-store');
        Route::put('redirections/update/{id}', [RedirectionController::class, 'update'])->name('redirections-update');
        Route::delete('redirections/delete/{id}', [RedirectionController::class, 'destroy'])->name('redirections-destroy');

        /* Référencement des pages fixes (Refonte-BO, B4) */
        Route::get('seo', [SeoController::class, 'edit'])->name('seo-edit');
        Route::put('seo', [SeoController::class, 'update'])->name('seo-update');
        Route::get('seo/controle', [SeoController::class, 'controle'])->name('seo-controle'); // R3

        /* Pages légales (Refonte-BO, B3) */
        Route::get('legales/manage', [PageLegaleController::class, 'index'])->name('legales-manage');
        Route::get('legales/edit/{id}', [PageLegaleController::class, 'edit'])->name('legales-edit');
        Route::put('legales/update/{id}', [PageLegaleController::class, 'update'])->name('legales-update');

        /* Textes des pages (Refonte-BO, B2) */
        Route::get('textes', [TexteController::class, 'edit'])->name('textes-edit');
        Route::put('textes', [TexteController::class, 'update'])->name('textes-update');

        /* Charte graphique : polices, tailles, couleurs, boutons du site (super admin et admin) */
        Route::get('design', [DesignController::class, 'edit'])->name('design-edit');
        Route::put('design', [DesignController::class, 'update'])->name('design-update');
        Route::delete('design', [DesignController::class, 'destroy'])->name('design-reset');

        Route::prefix('job-offer')
            ->group(function () {
                Route::get('manage', [JobController::class, 'manageJobsOffer'])
                    ->name('jobs-manage');
                Route::get('add', [JobController::class, 'create'])
                    ->name('add-job');
                Route::post('add', [JobController::class, 'store'])
                    ->name('added-job');
                Route::get('edit/{id}', [JobController::class, 'edit'])
                    ->name('edit-job');
                Route::get('show/{id}', [JobController::class, 'show'])
                    ->name('show-job');
                Route::put('update/{id}', [JobController::class, 'update']);
                Route::put('manage-update/{id}', [JobController::class, 'manageUpdate']);
                Route::delete('delete/{id}', [JobController::class, 'destroy'])
                    ->name('delete-job');
            });
    });

/*
|--------------------------------------------------------------------------
| Routes Front Office - Groupe MO
|--------------------------------------------------------------------------
*/
//Route::post('/submit', [ContactController::class, 'submit']);

// R1 : robots.txt hors du site privé, pour que la préprod réponde « Disallow: / » aux robots au lieu d'une connexion
Route::get('robots.txt', [\App\Http\Controllers\ReferencementController::class, 'robots']);

// D5 : un seul fichier de routes pour tous les environnements (avant : webProd.php / webPreprod.php copiés par script).
// Le site public n'est fermé que si config('groupemo.site_prive') : preprod et local, jamais en production.
Route::prefix('/')
    ->middleware(config('groupemo.site_prive') ? ['auth'] : [])
    ->group(function () {
        Route::get('/', HomeController::class)->name('home');

        /* Routes d'appel des Controllers et de leurs fonctions */
        Route::prefix('data')
            ->group(function () {
                Route::get('ongletsList', [HeaderOngletController::class, 'index']);
                Route::get('agencesList', [AgenceController::class, 'index']);
                Route::get('activitiesList', [ActivityController::class, 'index']);
                Route::get('teamsList', [TeamController::class, 'index']);
                Route::get('employeesList', [EmployeeController::class, 'index']);
                Route::get('chantiersList', [ConstructionController::class, 'index']);
                Route::get('jumbotronsList', [JumbotronController::class, 'index']);
                Route::get('articlesList', [PostController::class, 'indexPost']);
                Route::get('footerItemsList', [FooterController::class, 'index']);
                Route::get('footerLogosList', [FooterLogoController::class, 'index']);
                Route::get('footerNetworksList', [FooterNetworkController::class, 'index']);
                Route::get('contentsList', [ContentController::class, 'index']);
                Route::get('productsList', [ProductController::class, 'index']);
                Route::get('brandsList', [BrandController::class, 'index']);
                Route::get('servicesContactsList', [ServicesContactsController::class, 'index']);
                Route::get('limitsList', [LimitController::class, 'index']);
                Route::get('pillarsList', [PillarController::class, 'index']);
                Route::get('jobsOfferList', [JobController::class, 'index']);
                Route::get('searchList', [SearchController::class, 'index']);
                Route::get('pageLegale/{slug}', [PageLegaleController::class, 'show'])->where('slug', '[a-z0-9-]+');
            });

        /* ROUTE POUR L'ENVOI DE MAIL DEPUIS LE FRONT */
        Route::get('sitemap.xml', [SitemapsController::class, 'index']);
        Route::get('llms.txt', [\App\Http\Controllers\ReferencementController::class, 'llms']); // R8

        /* ROUTE POUR L'ENVOI DE MAIL DEPUIS LE FRONT */
        Route::post('submit', [ContactController::class, 'submit'])
            ->middleware('throttle:5,10');
        Route::post('store_file', [ContactController::class, 'fileStore'])
            ->middleware('throttle:5,1');

//        Route::get('/mail-v1', function () {
//            return view('templatesMails.contactMailV1');
//        });
//        Route::get('/mail-v2', function () {
//            return view('templatesMails.contactMailV2');
//        });

        Route::get('/{vue_capture?}', HomeController::class)
            ->where('vue_capture', '^(?:(?!api).)[/\w.-]*');
    });
