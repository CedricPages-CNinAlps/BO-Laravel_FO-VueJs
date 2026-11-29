<?php

namespace App\Http\Controllers;

use App\Models\Concerns\Historise;
use App\Models\User;
use App\Support\Design;
use App\Support\Redirections;
use App\Support\Reglages;
use App\Support\Seo;
use App\Support\Textes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Spatie\Activitylog\Models\Activity;

/** Refonte-BO (B8) : qui a modifié quoi, quand ; restauration d'une version précédente ou d'un élément supprimé. */
class HistoriqueController extends Controller
{
    public const MODULES = [
        'Activity' => 'Activité', 'Agence' => 'Agence', 'Brand' => 'Marque', 'Construction' => 'Chantier', 'Content' => 'Contenu',
        'Employee' => 'Employé', 'Footer' => 'Pied de page', 'FooterLogo' => 'Logo du pied de page', 'FooterNetwork' => 'Réseau social',
        'HeaderOnglet' => 'Menu', 'Job' => "Offre d'emploi", 'Jumbotron' => 'Bandeau', 'Limit' => "Page d'accueil", 'Picture' => 'Image',
        'Pillar' => 'Pilier', 'Post' => 'Actualité', 'Product' => 'Produit', 'ServicesContact' => 'Motif de contact', 'Team' => 'Équipe',
        'Video' => 'Vidéo', 'Texte' => 'Texte de page', 'PageLegale' => 'Page légale', 'SeoPage' => 'Référencement',
        'Reglage' => 'Réglage', 'DesignSetting' => 'Charte graphique', 'User' => 'Utilisateur',
    ];

    public function index(Request $request)
    {
        $activites = Activity::with('causer')->latest('id')
            ->when($request->query('qui'), fn ($q, $id) => $q->where('causer_type', User::class)->where('causer_id', $id))
            ->when($request->query('module'), fn ($q, $m) => $q->where('subject_type', 'App\\Models\\' . $m))
            ->when($request->query('jours'), fn ($q, $j) => $q->where('created_at', '>=', now()->subDays((int) $j)))
            ->paginate(30)->withQueryString();

        return view('contents.historique.historique', [
            'activites' => $activites,
            'utilisateurs' => User::orderBy('name')->get(['id', 'name']),
            'modules' => self::MODULES,
        ]);
    }

    public function restaurer($id)
    {
        $activite = Activity::findOrFail($id);
        $classe = $activite->subject_type;
        // seules les classes historisées, et jamais un compte (on rétablirait d'anciens droits)
        abort_unless(is_string($classe) && class_exists($classe) && in_array(Historise::class, class_uses_recursive($classe), true) && $classe !== User::class, 403);

        $proprietes = $activite->properties;
        if ($activite->event === 'updated' && ($avant = $proprietes['old'] ?? null)) {
            $element = $classe::findOrFail($activite->subject_id);
            $element->forceFill($avant)->save();
            $message = 'Version précédente rétablie.';
        } elseif ($activite->event === 'deleted' && ($valeurs = $proprietes['old'] ?? $proprietes['attributes'] ?? null)) { // v4 : valeurs supprimées dans « old »
            abort_if($classe::whereKey($activite->subject_id)->exists(), 409, 'Cet élément existe déjà.');
            (new $classe())->forceFill($valeurs + ['id' => $activite->subject_id])->save();
            $message = 'Élément remis en place.';
        } else {
            abort(422, 'Rien à restaurer pour cette ligne.');
        }

        foreach ([Textes::CACHE, Seo::CACHE, Design::CACHE, Reglages::CACHE, Redirections::CACHE] as $cache) {
            Cache::forget($cache);
        }

        return back()->with('success', $message . ' La restauration est elle-même notée dans l\'historique.');
    }
}
