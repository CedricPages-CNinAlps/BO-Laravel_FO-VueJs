<x-app-layout>
    <x-slot name="header">
        <h2>{{ __('Pages légales') }}</h2>
    </x-slot>

    <div class="text-start">
        <p class="text-secondary">Conditions générales d'utilisation et de vente affichées sur le site. Chaque titre de niveau 2 du texte devient un article du sommaire.</p>
        <table class="table bo-tableau">
            <thead><tr><th>Page</th><th>En vigueur au</th><th>PDF</th><th>Modifiée le</th><th></th></tr></thead>
            <tbody>
            @foreach ($pages as $page)
                <tr>
                    <td><strong>{{ $page->titre }}</strong><br><a href="{{ url($page->slug) }}" target="_blank" rel="noopener" class="small">/{{ $page->slug }} ↗</a></td>
                    <td>{{ $page->en_vigueur }}</td>
                    <td>@if ($page->pdf)<a href="{{ $page->pdf }}" target="_blank" rel="noopener">Voir</a>@else — @endif</td>
                    <td>{{ $page->updated_at?->format('d/m/Y H:i') }}</td>
                    <td class="text-end"><a class="btn btn-sm btn-success" href="{{ route('legales-edit', $page->id) }}">Modifier</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
