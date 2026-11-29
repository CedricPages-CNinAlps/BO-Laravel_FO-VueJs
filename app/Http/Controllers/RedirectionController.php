<?php

namespace App\Http\Controllers;

use App\Models\Redirection;
use App\Support\Redirections;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Refonte-BO (B5) : redirections 301 des anciennes adresses du site. */
class RedirectionController extends Controller
{
    public function index(Request $request)
    {
        $recherche = trim((string) $request->query('q'));
        $redirections = Redirection::query()
            ->when($recherche !== '', fn ($q) => $q->where(fn ($q) => $q->where('source', 'like', "%$recherche%")->orWhere('cible', 'like', "%$recherche%")))
            ->orderBy('source')->paginate(50)->withQueryString();

        return view('contents.redirections.manageRedirections', compact('redirections', 'recherche'));
    }

    public function store(Request $request)
    {
        Redirection::create($this->valider($request));
        Cache::forget(Redirections::CACHE);

        return back()->with('success', 'Redirection ajoutée.');
    }

    public function update(Request $request, $id)
    {
        $redirection = Redirection::findOrFail($id);
        $redirection->update($this->valider($request, $redirection->id));
        Cache::forget(Redirections::CACHE);

        return back()->with('success', 'Redirection modifiée.');
    }

    public function destroy($id)
    {
        Redirection::findOrFail($id)->delete();
        Cache::forget(Redirections::CACHE);

        return back()->with('success', 'Redirection supprimée.');
    }

    private function valider(Request $request, ?int $id = null): array
    {
        $donnees = $request->validate([
            // une adresse du site, jamais le BO ni la connexion (le middleware les ignore de toute façon)
            'source' => ['required', 'string', 'max:500', 'regex:~^/[^\s?#]*$~', 'not_regex:#^/(bo-groupe-mo|login|data)(/|$)#', Rule::unique('redirections', 'source')->ignore($id)],
            'cible' => ['required', 'string', 'max:500', 'regex:#^(/[^\s]*|https?://[^\s]+)$#', 'different:source'],
        ], [
            'source.regex' => "L'ancienne adresse doit commencer par « / », sans espace.",
            'source.not_regex' => "Le back-office et la connexion ne peuvent pas être redirigés.",
            'cible.regex' => 'La nouvelle adresse doit commencer par « / » (page du site) ou par https:// (autre site).',
        ]);
        $donnees['source'] = '/' . trim($donnees['source'], '/');

        // une source sous la cible bouclerait (/a → /a/b → /a/b/b…)
        if (str_starts_with($donnees['cible'], rtrim($donnees['source'], '/') . '/')) {
            throw ValidationException::withMessages(['cible' => "La nouvelle adresse est sous l'ancienne : la redirection tournerait en boucle."]);
        }

        return $donnees;
    }
}
