<?php

namespace App\Http\Controllers;

use App\Models\DesignSetting;
use App\Support\Design;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/** Onglet « Charte graphique » du BO : polices, tailles, couleurs et boutons du site (config/design.php). */
class DesignController extends Controller
{
    public function edit()
    {
        return view('contents.design.editDesign', [
            'groupes' => config('design.groupes'),
            'polices' => config('design.polices'),
            'valeurs' => Design::valeurs(),
        ]);
    }

    public function update(Request $request)
    {
        $regles = [];
        foreach (Design::definitions() as $cle => $def) {
            // Les cases à cocher décochées ne sont pas envoyées : elles valent 0.
            $regles[$cle] = $def['type'] === 'oui_non' ? ['nullable'] : ['required', function ($attr, $valeur, $echec) use ($def) {
                if (! Design::valide($def, $valeur)) {
                    $echec('« ' . $def['libelle'] . ' » : valeur refusée.');
                }
            }];
        }
        $request->validate($regles);

        foreach (Design::definitions() as $cle => $def) {
            $valeur = $def['type'] === 'oui_non' ? (int) $request->boolean($cle) : Design::normalise($def, $request->input($cle));
            DesignSetting::updateOrCreate(['cle' => $cle], ['valeur' => (string) $valeur]);
        }
        Cache::forget(Design::CACHE);

        return redirect()->route('design-edit')->with('success', 'Réglages enregistrés : ils sont en ligne sur le site.');
    }

    /** Retour à la charte graphique : on efface tout, les valeurs par défaut reprennent. */
    public function destroy()
    {
        DesignSetting::all()->each->delete(); // un par un : chaque suppression va dans l'historique (B8)
        Cache::forget(Design::CACHE);

        return redirect()->route('design-edit')->with('success', 'Charte graphique rétablie.');
    }
}
