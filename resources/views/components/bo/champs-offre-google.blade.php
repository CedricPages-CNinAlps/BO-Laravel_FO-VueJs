{{-- R11 : date limite et salaire chiffré d'une offre (formulaires d'ajout et d'édition), repris par Google pour l'emploi --}}
@props(['offre' => null])
<div class="col-12 text-start">
    <h5 class="mb-0">Pour Google pour l'emploi <i style="font-size: xx-small">(Facultatif, recommandé)</i></h5>
    <p class="form-text mb-0">Passée la date limite, l'offre disparaît du site sans être supprimée. Le salaire chiffré n'est montré aux candidats que si le champ « Salaire » est vide.</p>
</div>
<div class="col-sm-3">
    <label class="form-label" for="date_limite">Date limite de candidature</label>
    <input class="form-control" type="date" id="date_limite" name="date_limite" value="{{ old('date_limite', $offre?->date_limite?->format('Y-m-d')) }}">
</div>
<div class="col-sm-3">
    <label class="form-label" for="salaire_min">Salaire brut minimum (€)</label>
    <input class="form-control" type="number" min="1" max="1000000" step="1" id="salaire_min" name="salaire_min" value="{{ old('salaire_min', $offre?->salaire_min) }}" placeholder="2100">
</div>
<div class="col-sm-3">
    <label class="form-label" for="salaire_max">Salaire brut maximum (€)</label>
    <input class="form-control" type="number" min="1" max="1000000" step="1" id="salaire_max" name="salaire_max" value="{{ old('salaire_max', $offre?->salaire_max) }}" placeholder="Facultatif">
</div>
<div class="col-sm-3">
    <label class="form-label" for="salaire_periode">Par</label>
    @php($periode = old('salaire_periode', $offre?->salaire_periode ?? 'MONTH'))
    <select class="form-select" id="salaire_periode" name="salaire_periode">
        @foreach (\App\Models\Job::PERIODES as $valeur => $libelle)
            <option value="{{ $valeur }}" @selected($periode === $valeur)>{{ $libelle }}</option>
        @endforeach
    </select>
</div>
@if ($errors->hasAny(['date_limite', 'salaire_min', 'salaire_max', 'salaire_periode']))
    <div class="col-12 text-start text-danger">
        @foreach ($errors->only(['date_limite', 'salaire_min', 'salaire_max', 'salaire_periode']) as $erreur)<p class="mb-0">{{ $erreur }}</p>@endforeach
    </div>
@endif
