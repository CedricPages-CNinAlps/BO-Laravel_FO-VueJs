<x-app-layout>
    <x-slot name="header">
        <h2>{{ __('Historique des modifications') }}</h2>
    </x-slot>

    @php
        $evenements = ['created' => ['Ajouté', 'text-bg-success'], 'updated' => ['Modifié', 'text-bg-primary'], 'deleted' => ['Supprimé', 'text-bg-danger']];
        $court = fn ($v) => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags(is_scalar($v) || $v === null ? (string) $v : json_encode($v, JSON_UNESCAPED_UNICODE)))), 80);
        $nom = function ($a) {
            $p = $a->properties['attributes'] ?? $a->properties['old'] ?? [];
            $s = $a->subject;
            foreach (['name', 'titre', 'title', 'cle', 'chemin', 'subtitle'] as $champ) {
                if ($v = $s?->{$champ} ?? ($p[$champ] ?? null)) { return $v; }
            }
            return '#' . $a->subject_id;
        };
    @endphp

    <div class="text-start">
        <p class="text-secondary">Chaque ajout, modification et suppression faits dans le back-office, gardés 12 mois. Une modification ou une suppression peut être annulée.</p>

        <form method="get" class="d-flex flex-wrap gap-2 mb-3">
            <select class="form-select w-auto" name="qui" aria-label="Utilisateur">
                <option value="">Tous les utilisateurs</option>
                @foreach ($utilisateurs as $u)<option value="{{ $u->id }}" @selected(request('qui') == $u->id)>{{ $u->name }}</option>@endforeach
            </select>
            <select class="form-select w-auto" name="module" aria-label="Module">
                <option value="">Tous les modules</option>
                @foreach ($modules as $classe => $libelle)<option value="{{ $classe }}" @selected(request('module') === $classe)>{{ $libelle }}</option>@endforeach
            </select>
            <select class="form-select w-auto" name="jours" aria-label="Période">
                <option value="">Depuis le début</option>
                @foreach ([1 => "Aujourd'hui", 7 => '7 derniers jours', 30 => '30 derniers jours'] as $j => $libelle)<option value="{{ $j }}" @selected(request('jours') == $j)>{{ $libelle }}</option>@endforeach
            </select>
            <button class="btn btn-outline-secondary" type="submit">Filtrer</button>
        </form>

        <table class="table bo-tableau align-middle">
            <thead><tr><th>Quand</th><th>Qui</th><th>Quoi</th><th>Modification</th><th></th></tr></thead>
            <tbody>
            @forelse ($activites as $a)
                @php($module = $modules[class_basename($a->subject_type)] ?? class_basename($a->subject_type))
                <tr>
                    <td class="text-nowrap small">{{ $a->created_at->format('d/m/Y H:i') }}</td>
                    <td class="small">{{ $a->causer?->name ?? 'Système' }}</td>
                    <td><span class="badge {{ $evenements[$a->event][1] ?? 'text-bg-light' }}">{{ $evenements[$a->event][0] ?? $a->description }}</span>
                        <div class="small mt-1">{{ $module }} · {{ \Illuminate\Support\Str::limit(strip_tags((string) $nom($a)), 50) }}</div></td>
                    <td class="small">
                        @if ($a->event === 'updated')
                            @foreach (($a->properties['attributes'] ?? []) as $champ => $apres)
                                <div><span class="text-secondary">{{ $champ }} :</span> <del class="text-danger">{{ $court($a->properties['old'][$champ] ?? '') }}</del> → <ins class="text-success text-decoration-none">{{ $court($apres) }}</ins></div>
                            @endforeach
                        @elseif ($a->event === 'deleted')
                            Placé dans la corbeille
                        @endif
                    </td>
                    <td class="text-end">
                        @if (in_array($a->event, ['updated', 'deleted'], true) && $a->subject_type !== \App\Models\User::class)
                            <form action="{{ route('historique-restaurer', $a->id) }}" method="post" onsubmit="return confirm(@js($a->event === 'deleted' ? 'Remettre cet élément en place ?' : 'Revenir aux valeurs d’avant cette modification ?'))">
                                @csrf
                                <button class="btn btn-sm btn-outline-success" type="submit">Restaurer</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-secondary">Aucune modification enregistrée pour ces filtres.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $activites->links() }}
    </div>
</x-app-layout>
