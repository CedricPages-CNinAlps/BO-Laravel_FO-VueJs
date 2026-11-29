<?php

namespace App\Http\Controllers;

use App\Models\Texte;
use App\Support\Textes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/** Refonte-BO (B2) : titres, sur-titres, chapeaux et chiffres clés des pages du site. */
class TexteController extends Controller
{
    public function edit()
    {
        return view('contents.textes.editTextes', [
            'pages' => config('textes'),
            'valeurs' => Textes::bruts(),
            'saisis' => Texte::pluck('valeur', 'cle')->all(),
        ]);
    }

    public function update(Request $request)
    {
        $regles = [];
        foreach (Textes::definitions() as $cle => $def) {
            $regles[$this->champ($cle)] = match ($def['type']) {
                'nombre' => ['nullable', 'integer', 'min:0', 'max:9999999'],
                'paragraphe' => ['nullable', 'string', 'max:1000'],
                default => ['nullable', 'string', 'max:255'],
            };
        }
        $donnees = $request->validate($regles);

        foreach (Textes::definitions() as $cle => $def) {
            $valeur = trim((string) ($donnees[$this->champ($cle)] ?? ''));
            if ($valeur === '' || $valeur === $def['defaut']) {
                Texte::where('cle', $cle)->first()?->delete(); // vide ou identique = texte d'origine ; par le modèle : historisé (B8)
            } else {
                Texte::updateOrCreate(['cle' => $cle], ['valeur' => $valeur]);
            }
        }
        Cache::forget(Textes::CACHE);

        return back()->with('success', 'Textes enregistrés : ils sont en ligne sur le site.');
    }

    /** Les points des clés deviennent des tirets bas dans les noms de champs (PHP les lit comme des tableaux sinon). */
    public static function champ(string $cle): string
    {
        return str_replace('.', '__', $cle);
    }
}
