<?php

namespace App\Http\Controllers;

use App\Models\Reglage;
use App\Models\User;
use App\Support\Reglages;
use App\Support\Textes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

/**
 * Refonte-BO : B6 « Formulaires et destinataires » (module destinataires) et B9 « Réglages généraux » (module reglages).
 * Chaque valeur saisie remplace la variable du .env correspondante ; un champ vidé lui rend la main.
 */
class ReglageController extends Controller
{
    public function destinataires()
    {
        return $this->page('destinataires', 'Formulaires et destinataires', route('destinataires-update'));
    }

    public function generaux()
    {
        return $this->page('generaux', 'Réglages généraux', route('reglages-update'), ['maintenance' => App::isDownForMaintenance()]);
    }

    public function updateDestinataires(Request $request)
    {
        $changes = $this->enregistrer($request, 'destinataires');
        if ($changes) {
            // Un destinataire détourné recevrait les messages des clients : chaque changement est signalé aux super admins.
            $supers = User::where('role', config('groupemo.roles.super'))->pluck('email')->filter()->all();
            if ($supers) {
                $texte = "Bonjour,\n\n" . Auth::user()->name . " a modifié les destinataires des formulaires du site :\n\n"
                    . collect($changes)->map(fn ($c, $cle) => '- ' . $c['libelle'] . ' : « ' . ($c['avant'] ?: 'valeur du .env') . ' » → « ' . ($c['apres'] ?: 'valeur du .env') . ' »')->implode("\n")
                    . "\n\nSi ce changement n'est pas attendu, rétablissez les adresses dans le back-office (Site > Formulaires et destinataires).";
                Mail::raw($texte, fn ($m) => $m->from('noreply@groupe-mo.fr')->to($supers)->subject('Groupe MO : destinataires des formulaires modifiés'));
            }
        }

        return back()->with('success', $changes ? 'Réglages enregistrés. Les super administrateurs ont été prévenus par email.' : 'Aucun changement.');
    }

    public function updateGeneraux(Request $request)
    {
        $changes = $this->enregistrer($request, 'generaux');

        return back()->with('success', $changes ? 'Réglages enregistrés.' : 'Aucun changement.');
    }

    /** Ferme ou rouvre le site public ; le BO reste ouvert (PreventRequestsDuringMaintenance::$except). */
    public function maintenance(Request $request)
    {
        if ($request->boolean('activer')) {
            Artisan::call('down', ['--retry' => 600]);
            $message = 'Site public fermé : les visiteurs voient une page « maintenance ». Le back-office reste accessible.';
        } else {
            Artisan::call('up');
            $message = 'Site public rouvert.';
        }

        return back()->with('success', $message);
    }

    /** Vide le cache de l'application (réglages, textes, charte, référencement sont relus en base) et des vues. */
    public function viderCache()
    {
        Cache::flush();
        Artisan::call('view:clear');

        return back()->with('success', 'Cache vidé.');
    }

    private function page(string $page, string $titre, string $action, array $extra = [])
    {
        $saisis = Reglage::pluck('valeur', 'cle')->all();
        $valeurs = [];
        foreach (Reglages::definitions($page) as $cle => $def) {
            $valeurs[$cle] = ['saisi' => $saisis[$cle] ?? null, 'en_vigueur' => config($cle)];
        }

        return view('contents.reglages.editReglages', ['blocs' => config("reglages.$page"), 'valeurs' => $valeurs, 'titre' => $titre, 'action' => $action] + $extra);
    }

    /** @return array<string, array{libelle: string, avant: ?string, apres: ?string}> réglages modifiés */
    private function enregistrer(Request $request, string $page): array
    {
        $defs = Reglages::definitions($page);
        $champ = fn (string $cle) => str_replace('.', '__', $cle);
        $request->validate(collect($defs)->mapWithKeys(fn ($def, $cle) => [$champ($cle) => Reglages::regles($def)])->all());

        $changes = [];
        foreach ($defs as $cle => $def) {
            $avant = Reglage::where('cle', $cle)->value('valeur');
            $apres = trim((string) $request->input($champ($cle)));
            $apres = $apres === '' ? null : $apres; // « 0 » (non) est une valeur, pas un champ vide
            if ($avant === $apres) {
                continue;
            }
            $apres === null ? Reglage::where('cle', $cle)->first()?->delete() : Reglage::updateOrCreate(['cle' => $cle], ['valeur' => $apres]);
            $changes[$cle] = ['libelle' => $def['libelle'], 'avant' => $avant, 'apres' => $apres];
        }
        Cache::forget(Reglages::CACHE);
        Cache::forget(Textes::CACHE); // la mention RGPD cite la durée de conservation

        return $changes;
    }
}
