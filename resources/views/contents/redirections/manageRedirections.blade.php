<x-app-layout>
    <x-slot name="header">
        <h2>{{ __('Redirections') }}</h2>
    </x-slot>

    <div class="text-start">
        <p class="text-secondary">Une ancienne adresse du site renvoie vers une nouvelle (redirection 301, qui transmet le référencement).
            Elle vaut aussi pour les adresses placées dessous : <code>/nos-produits</code> redirige aussi <code>/nos-produits/un-produit</code>.</p>

        <form action="{{ route('redirections-store') }}" method="post" class="bo-carte mb-3">
            @csrf
            <h3>Ajouter une redirection</h3>
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label" for="source">Ancienne adresse</label>
                    <input class="form-control" id="source" name="source" placeholder="/ancienne-page" required maxlength="500" value="{{ old('source') }}">
                </div>
                <div class="col-md-5">
                    <label class="form-label" for="cible">Nouvelle adresse</label>
                    <input class="form-control" id="cible" name="cible" placeholder="/nouvelle-page ou https://…" required maxlength="500" value="{{ old('cible') }}">
                </div>
                <div class="col-md-2"><button class="btn btn-success w-100" type="submit">Ajouter</button></div>
            </div>
        </form>

        <form method="get" class="d-flex gap-2 mb-3" role="search">
            <input class="form-control" type="search" name="q" value="{{ $recherche }}" placeholder="Chercher une adresse…" aria-label="Chercher une adresse">
            <button class="btn btn-outline-secondary" type="submit">Chercher</button>
        </form>

        <table class="table bo-tableau align-middle">
            <thead><tr><th>Ancienne adresse</th><th>Nouvelle adresse</th><th class="text-end">Utilisée</th><th></th></tr></thead>
            <tbody>
            @forelse ($redirections as $r)
                <tr>
                    <td colspan="2">
                        <form action="{{ route('redirections-update', $r->id) }}" method="post" class="row g-2">
                            @method('PUT') @csrf
                            <div class="col-md-6"><input class="form-control form-control-sm" name="source" value="{{ $r->source }}" required maxlength="500" aria-label="Ancienne adresse"></div>
                            <div class="col-md-5"><input class="form-control form-control-sm" name="cible" value="{{ $r->cible }}" required maxlength="500" aria-label="Nouvelle adresse"></div>
                            <div class="col-md-1"><button class="btn btn-sm btn-outline-secondary" type="submit" title="Enregistrer cette ligne">OK</button></div>
                        </form>
                    </td>
                    <td class="text-end small text-secondary">{{ $r->utilisations }} fois<br>{{ $r->derniere_utilisation?->format('d/m/Y') }}</td>
                    <td class="text-end">
                        <form action="{{ route('redirections-destroy', $r->id) }}" method="post" onsubmit="return confirm(@js('Supprimer la redirection de ' . $r->source . ' ?'))">
                            @method('DELETE') @csrf
                            <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-secondary">Aucune redirection.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $redirections->links() }}
    </div>
</x-app-layout>
