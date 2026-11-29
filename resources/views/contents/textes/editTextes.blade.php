<x-app-layout>
    <x-slot name="header">
        <h2>{{ __('Textes des pages') }}</h2>
    </x-slot>

    <form action="{{ route('textes-update') }}" method="post" class="bo-formulaire text-start">
        @method('PUT')
        @csrf
        <div class="bo-entete-page">
            <p class="text-secondary mb-0">Titres, sur-titres, chapeaux et chiffres clés des pages du site. Un champ vidé reprend le texte d'origine.</p>
            <button type="submit" class="btn btn-success">Enregistrer et mettre en ligne</button>
        </div>

        <ul class="nav nav-pills bo-onglets mb-3" role="tablist">
            @foreach ($pages as $page => $blocs)
                <li class="nav-item" role="presentation">
                    <button class="nav-link @if ($loop->first) active @endif" type="button" role="tab" data-bs-toggle="pill"
                            data-bs-target="#page-{{ $loop->index }}" aria-controls="page-{{ $loop->index }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $page }}</button>
                </li>
            @endforeach
        </ul>

        <div class="tab-content">
            @foreach ($pages as $page => $blocs)
                <div class="tab-pane fade @if ($loop->first) show active @endif" id="page-{{ $loop->index }}" role="tabpanel">
                    @foreach ($blocs as $bloc => $champs)
                        <fieldset class="bo-carte mb-3">
                            <legend>{{ $bloc }}</legend>
                            <div class="row g-3">
                                @foreach ($champs as $cle => $def)
                                    @php($nom = \App\Http\Controllers\TexteController::champ($cle))
                                    @php($modifie = isset($saisis[$cle]))
                                    <div class="{{ $def['type'] === 'nombre' ? 'col-sm-4' : ($def['type'] === 'paragraphe' ? 'col-12' : 'col-sm-6') }}">
                                        <label class="form-label" for="{{ $nom }}">{{ $def['libelle'] }}
                                            @if ($modifie)<span class="badge text-bg-light ms-1">modifié</span>@endif
                                        </label>
                                        @if ($def['type'] === 'paragraphe')
                                            <textarea class="form-control" id="{{ $nom }}" name="{{ $nom }}" rows="2" maxlength="1000" placeholder="{{ $def['defaut'] }}">{{ old($nom, $valeurs[$cle]) }}</textarea>
                                        @else
                                            <input class="form-control" id="{{ $nom }}" name="{{ $nom }}" placeholder="{{ $def['defaut'] }}"
                                                   value="{{ old($nom, $valeurs[$cle]) }}"
                                                   @if ($def['type'] === 'nombre') type="number" min="0" max="9999999" @else type="text" maxlength="255" @endif>
                                        @endif
                                        @if ($modifie)
                                            <div class="form-text">D'origine : « {{ $def['defaut'] }} »
                                                <button type="button" class="btn btn-link btn-sm p-0 align-baseline" onclick="this.closest('div.col-12, div[class^=col-]').querySelector('input, textarea').value = ''">Rétablir</button>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-success">Enregistrer et mettre en ligne</button>
    </form>
</x-app-layout>
