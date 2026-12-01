<?php

namespace App\Http\Controllers;

use App\Support\ControleSeo;
use App\Models\Brand;
use App\Models\ContactSave;
use App\Models\Job;
use App\Models\Post;
use App\Models\Product;
use App\Support\Droits;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;

/** Refonte-BO (B1) : tableau de bord, adapté au rôle (indicateurs, dernières modifications, raccourcis). */
class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();
        $peut = fn (string $module, string $action = 'read') => Droits::peut($user, $module, $action);

        $indicateurs = [];
        if ($peut('contactsaved')) {
            $semaine = ContactSave::visiblePour($user)->where('created_at', '>=', now()->subDays(7));
            $candidatures = (clone $semaine)->where('service', 'Recrutement')->count();
            $indicateurs[] = ['valeur' => $semaine->count(), 'libelle' => 'messages reçus en 7 jours', 'detail' => $candidatures ? "dont $candidatures candidature" . ($candidatures > 1 ? 's' : '') : null, 'route' => 'archives-manage'];
        }
        if ($peut('job-offer', 'write')) {
            $indicateurs[] = ['valeur' => Job::visible()->enCours()->count(), 'libelle' => "offres d'emploi en ligne", 'detail' => null, 'route' => 'jobs-manage'];
        }
        if ($peut('posts', 'write')) {
            // brouillons : ajoutés mais jamais mis en ligne (actualités, marques, produits)
            $horsLigne = Post::count() - Post::visible()->count();
            $indicateurs[] = ['valeur' => $horsLigne, 'libelle' => 'actualités hors ligne', 'detail' => $horsLigne ? 'brouillons à publier ?' : null, 'route' => 'posts-manage', 'alerte' => $horsLigne > 0];
            $indicateurs[] = ['valeur' => Product::visible()->count(), 'libelle' => 'produits en ligne', 'detail' => Brand::visible()->count() . ' marques', 'route' => 'products-manage'];
        }

        if ($peut('seo')) {
            $seo = collect(ControleSeo::defauts());
            $indicateurs[] = ['valeur' => $seo->pluck('url')->unique()->count(), 'libelle' => 'pages à revoir pour Google', 'detail' => $seo->count() ? $seo->count() . ' points (Contrôle SEO)' : null, 'route' => 'seo-controle', 'alerte' => $seo->isNotEmpty()];
        }

        $modifications = $peut('historique')
            ? Activity::with('causer')->latest('id')->limit(6)->get()
            : Activity::with('causer')->where('causer_type', $user::class)->where('causer_id', $user->id)->latest('id')->limit(6)->get();

        // raccourcis : les entrées du menu que ce rôle peut modifier, les plus utiles d'abord
        $raccourcis = collect([
            ['posts-manage', 'posts', 'Nouvelle actualité', 'Contenus', 'add-post'],
            ['jobs-manage', 'job-offer', "Nouvelle offre d'emploi", 'Recrutement', 'add-job'],
            ['pictures.index', 'pictures', 'Ajouter des images', 'Médiathèque', 'pictures.create'],
            ['textes-edit', 'textes', 'Modifier un texte', 'Textes des pages', 'textes-edit'],
            ['archives-manage', 'contactsaved', 'Lire les messages', 'Messages reçus', 'archives-manage'],
            ['agence-manage', 'agence', "Horaires d'une agence", 'Agences', 'agence-manage'],
        ])->filter(fn ($r) => $peut($r[1], $r[1] === 'contactsaved' ? 'read' : 'write'))
            ->map(fn ($r) => ['route' => $r[4], 'libelle' => $r[2], 'module' => $r[3]])->values();

        return view('dashboard', compact('indicateurs', 'modifications', 'raccourcis'));
    }
}
