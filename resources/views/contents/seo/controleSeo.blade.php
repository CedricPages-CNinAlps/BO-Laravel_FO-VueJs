<x-app-layout>
    <x-slot name="header">
        <h2>{{ __('Contrôle SEO') }}</h2>
    </x-slot>

    {{-- R3 : défauts de référencement des pages en ligne (App\Support\ControleSeo) --}}
    <div class="text-start">
        <div class="bo-entete-page">
            <p class="text-secondary mb-0">Pages en ligne dont le titre, la description ou l'image peuvent gêner leur affichage dans Google et dans les partages.<br>
                Repères : titre de {{ \App\Support\ControleSeo::TITRE_MAX }} caractères au plus, description de {{ \App\Support\ControleSeo::DESCRIPTION_MIN }} à {{ \App\Support\ControleSeo::DESCRIPTION_MAX }} caractères.</p>
            <a class="btn btn-outline-secondary" href="{{ route('seo-edit') }}">Pages fixes</a>
        </div>

        @if ($defauts)
            <p><strong>{{ count($defauts) }}</strong> point{{ count($defauts) > 1 ? 's' : '' }} à revoir sur {{ collect($defauts)->pluck('url')->unique()->count() }} page{{ collect($defauts)->pluck('url')->unique()->count() > 1 ? 's' : '' }}.</p>
            <table class="table bo-tableau align-middle">
                <thead><tr><th>Page</th><th>À revoir</th><th></th></tr></thead>
                <tbody>
                @foreach ($defauts as $d)
                    <tr>
                        <td>{{ $d['page'] }}<br><a class="small" href="{{ url($d['url']) }}" target="_blank" rel="noopener">/{{ $d['url'] }} ↗</a></td>
                        <td>{{ $d['defaut'] }}</td>
                        <td class="text-end">@if ($d['edition'])<a class="btn btn-sm btn-outline-secondary" href="{{ $d['edition'] }}">Corriger</a>@endif</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <div class="bo-carte">Aucun défaut : toutes les pages en ligne ont un titre, une description et une image corrects.</div>
        @endif
    </div>
</x-app-layout>
