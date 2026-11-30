<?php

namespace App\Http\Controllers;

use App\Models\SeoPage;
use App\Support\ControleSeo;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/** Refonte-BO (B4) : titre et description affichés par Google pour chaque page fixe du site. */
class SeoController extends Controller
{
    public function edit()
    {
        return view('contents.seo.editSeo', ['defauts' => config('seo.pages'), 'valeurs' => Seo::pages()]);
    }

    /** R3 : défauts de référencement des pages en ligne. */
    public function controle()
    {
        return view('contents.seo.controleSeo', ['defauts' => ControleSeo::defauts()]);
    }

    public function update(Request $request)
    {
        $regles = [];
        foreach (array_keys(config('seo.pages')) as $i => $chemin) {
            $regles["pages.$i.titre"] = 'nullable|string|max:70';
            $regles["pages.$i.description"] = 'nullable|string|max:300';
        }
        $request->validate($regles);

        foreach (array_keys(config('seo.pages')) as $i => $chemin) {
            $defaut = config("seo.pages.$chemin");
            $titre = trim((string) $request->input("pages.$i.titre"));
            $description = trim((string) $request->input("pages.$i.description"));
            // vide ou identique à l'origine : rien en base, la valeur d'origine s'applique
            $titre = $titre === $defaut['titre'] ? '' : $titre;
            $description = $description === $defaut['description'] ? '' : $description;
            if ($titre === '' && $description === '') {
                SeoPage::where('chemin', $chemin)->first()?->delete(); // par le modèle : notée dans l'historique (B8)
            } else {
                SeoPage::updateOrCreate(['chemin' => $chemin], ['titre' => $titre ?: null, 'description' => $description ?: null]);
            }
        }
        Cache::forget(Seo::CACHE);

        return back()->with('success', 'Référencement enregistré. Google le prendra en compte à son prochain passage.');
    }
}
