<x-app-layout>
    <x-slot name="header">
        <h2>Bonjour {{ Auth::user()->name }}</h2>
    </x-slot>

    @php($evenements = ['created' => 'a ajouté', 'updated' => 'a modifié', 'deleted' => 'a supprimé'])

    <div class="text-start">
        <p class="text-secondary">Voici ce qui s'est passé sur le site cette semaine.</p>

        @if ($indicateurs)
            <div class="row g-3 mb-3">
                @foreach ($indicateurs as $i)
                    <div class="col-sm-6 col-xl-3">
                        <a href="{{ route($i['route']) }}" class="bo-carte d-block h-100 text-decoration-none bo-indicateur">
                            <b @class(['text-danger' => $i['alerte'] ?? false])>{{ number_format($i['valeur'], 0, ',', ' ') }}</b>
                            <span>{{ $i['libelle'] }}</span>
                            @if ($i['detail'])<small @class(['text-danger' => $i['alerte'] ?? false])>{{ $i['detail'] }}</small>@endif
                        </a>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="row g-3">
            <div class="col-lg-7">
                <div class="bo-carte h-100">
                    <h3>Dernières modifications</h3>
                    <ul class="list-unstyled mb-0">
                        @forelse ($modifications as $m)
                            <li class="d-flex gap-2 py-2 border-top">
                                <span class="bo-avatar flex-shrink-0">{{ mb_strtoupper(mb_substr($m->causer?->name ?? 'S', 0, 2)) }}</span>
                                <span>{{ $m->causer?->name ?? 'Système' }} {{ $evenements[$m->event] ?? $m->description }}
                                    {{ mb_strtolower(\App\Http\Controllers\HistoriqueController::MODULES[class_basename($m->subject_type)] ?? class_basename($m->subject_type)) }}
                                    <span class="text-secondary small d-block">{{ $m->created_at->diffForHumans() }}</span></span>
                            </li>
                        @empty
                            <li class="text-secondary">Aucune modification pour l'instant.</li>
                        @endforelse
                    </ul>
                    @if (\App\Support\Droits::peut(Auth::user(), 'historique'))
                        <a class="d-inline-block mt-2 fw-semibold" href="{{ route('historique') }}">Tout l'historique →</a>
                    @endif
                </div>
            </div>
            <div class="col-lg-5">
                <div class="bo-carte h-100">
                    <h3>Raccourcis</h3>
                    @if ($raccourcis->isEmpty())
                        <p class="text-secondary mb-0">Votre compte permet de consulter le back-office : utilisez le menu à gauche.</p>
                    @else
                        <div class="row g-2">
                            @foreach ($raccourcis as $r)
                                <div class="col-6"><a class="bo-raccourci" href="{{ route($r['route']) }}">{{ $r['libelle'] }}<small>{{ $r['module'] }}</small></a></div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if (! in_array(Auth::user()->role, [config('groupemo.roles.reader'), config('groupemo.roles.editor'), config('groupemo.roles.rh')], true))
            <div class="bo-carte mt-3 text-center">
                <h3>Données statistiques du site en plus de Matomo</h3>
                <iframe class="rapportGoogle" title="Rapport Google Data Studio"
                        src="https://datastudio.google.com/embed/reporting/6a29f87a-5e43-4178-bd7f-31d650ddc869/page/oRovC"
                        frameborder="0" style="border:0; display:block; margin:0 auto" allowfullscreen></iframe>
            </div>
        @endif
    </div>

    <style>
        .bo-indicateur b { display: block; font-size: 2rem; line-height: 1.1; color: var(--encre); }
        .bo-indicateur span { color: var(--texte-2); font-size: .875rem; }
        .bo-indicateur small { display: block; color: var(--vert); font-weight: 600; }
        .bo-indicateur:hover { box-shadow: var(--o-2); }
        .bo-raccourci { display: block; height: 100%; border: 1px solid var(--trait); border-radius: var(--r-petit); padding: 10px 12px; font-weight: 600; text-decoration: none; color: var(--texte); }
        .bo-raccourci:hover { border-color: var(--vert); color: var(--vert); }
        .bo-raccourci small { display: block; font-weight: 400; color: var(--texte-2); }
    </style>
</x-app-layout>
