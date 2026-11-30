<x-app-layout>
    <x-slot name="header">
        <h2>{{ $titre }}</h2>
    </x-slot>

    <div class="text-start">
        <form action="{{ $action }}" method="post">
            @method('PUT')
            @csrf
            <div class="bo-entete-page">
                <p class="text-secondary mb-0">Une valeur saisie ici remplace celle du fichier de configuration du serveur (.env). Un champ vidé lui rend la main.</p>
                <button type="submit" class="btn btn-success">Enregistrer</button>
            </div>

            @foreach ($blocs as $bloc => $champs)
                <fieldset class="bo-carte mb-3">
                    <legend>{{ $bloc }}</legend>
                    <div class="row g-3">
                        @foreach ($champs as $cle => $def)
                            @php($nom = str_replace('.', '__', $cle))
                            <div class="col-md-6">
                                <label class="form-label" for="{{ $nom }}">{{ $def['libelle'] }}</label>
                                @if ($def['type'] === 'oui_non')
                                    @php($choix = (string) old($nom, $valeurs[$cle]['saisi']))
                                    <select class="form-select" id="{{ $nom }}" name="{{ $nom }}">
                                        <option value="">Valeur du serveur</option>
                                        <option value="1" @selected($choix === '1')>Oui</option>
                                        <option value="0" @selected($choix === '0')>Non</option>
                                    </select>
                                @else
                                    <input class="form-control" id="{{ $nom }}" name="{{ $nom }}"
                                           @if ($def['type'] === 'email') type="email" maxlength="255" @elseif ($def['type'] === 'nombre') type="number" min="{{ $def['min'] }}" max="{{ $def['max'] }}" @else type="text" maxlength="40" pattern="[A-Za-z0-9-]+" @endif
                                           value="{{ old($nom, $valeurs[$cle]['saisi']) }}" placeholder="{{ $valeurs[$cle]['en_vigueur'] }}">
                                @endif
                                <div class="form-text">
                                    @if ($valeurs[$cle]['saisi'] === null)
                                        Valeur du serveur : {{ is_bool($valeurs[$cle]['en_vigueur']) ? ($valeurs[$cle]['en_vigueur'] ? 'oui' : 'non') : ($valeurs[$cle]['en_vigueur'] ?: 'aucune') }}.
                                    @else
                                        Saisi ici (remplace la valeur du serveur).
                                    @endif
                                    {{ $def['aide'] ?? '' }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
        </form>

        @isset($maintenance)
            <div class="bo-carte mb-3">
                <h3>Maintenance</h3>
                @if ($maintenance)
                    <p><span class="badge text-bg-warning">Site public fermé</span> Les visiteurs voient une page « maintenance ». Le back-office reste accessible.</p>
                    <form action="{{ route('reglages-maintenance') }}" method="post">@csrf<input type="hidden" name="activer" value="0">
                        <button class="btn btn-success" type="submit">Rouvrir le site</button></form>
                @else
                    <p class="text-secondary">Ferme le site public le temps d'une intervention (le back-office reste ouvert).</p>
                    <form action="{{ route('reglages-maintenance') }}" method="post" data-confirmer="Fermer le site public pour tous les visiteurs ?">@csrf<input type="hidden" name="activer" value="1">
                        <button class="btn btn-outline-danger" type="submit">Fermer le site public</button></form>
                @endif
            </div>
            <div class="bo-carte">
                <h3>Cache</h3>
                <p class="text-secondary">À utiliser si une modification n'apparaît pas sur le site.</p>
                <form action="{{ route('reglages-cache') }}" method="post">@csrf
                    <button class="btn btn-outline-secondary" type="submit">Vider le cache</button></form>
            </div>
        @endisset
    </div>
</x-app-layout>
