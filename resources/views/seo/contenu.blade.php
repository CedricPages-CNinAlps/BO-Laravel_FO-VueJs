{{--
    R6 : version texte de la page, servie dans <div id="app"> et remplacée par Vue dès son démarrage.
    Pour les robots qui n'exécutent pas le JavaScript (ChatGPT, Claude, Perplexity, aperçus de lien) : ils lisent
    le même contenu que le visiteur. Tout passe par {{ }} (texte échappé) : aucun HTML saisi dans le BO n'est rendu ici.
--}}
@php
    $texte = fn ($html) => \App\Support\PagePublique::paragraphes($html);
    $chemin = $page?->chemin;
    $pages = config('seo.pages');
    $agences = in_array($chemin, ['', 'le-groupe', 'agences', 'contact-prenons-un-cafe', 'ouverture-compte-professionnel'], true) ? \App\Support\PagePublique::agences() : collect();
@endphp
<div class="seo-texte conteneur">
    <nav aria-label="Menu principal">
        <ul>
            @foreach (['', 'le-groupe', 'agences', 'nos-produits', 'nos-marques', 'actualites', 'nous-rejoindre', 'contact-prenons-un-cafe'] as $lien)
                <li><a href="{{ url($lien) }}">{{ $pages[$lien]['libelle'] }}</a></li>
            @endforeach
        </ul>
    </nav>

    <main>
        @if (! $page)
            <h1>Page introuvable</h1>
            <p>Cette adresse n'existe pas ou plus. <a href="{{ url('/') }}">Retour à l'accueil du Groupe MO</a></p>
        @else
            @if ($page->ariane)
                <nav aria-label="Fil d'Ariane"><ol>
                    @foreach ($page->ariane as [$libelle, $lien])<li><a href="{{ url($lien) }}">{{ $libelle }}</a></li>@endforeach
                    <li>{{ $page->titre }}</li>
                </ol></nav>
            @endif

            <h1>{{ $page->type === 'fixe' ? 'Groupe MO - ' . $page->titre : $page->titre }}</h1>

            @switch ($page->type)
                @case ('article')
                    @if ($page->element->abstract)
                        @foreach ($texte($page->element->abstract) as $p)<p><strong>{{ $p }}</strong></p>@endforeach
                    @endif
                    @foreach ($texte($page->element->content) as $p)<p>{{ $p }}</p>@endforeach
                    <p>Publié le {{ $page->element->created_at?->translatedFormat('j F Y') }}</p>
                    @break

                @case ('produit')
                    <p>Marque : {{ $page->element->brand }}@if ($page->element->category) · Catégorie : {{ $page->element->category }}@endif</p>
                    @foreach ([...$texte($page->element->description), ...$texte($page->element->detail)] as $p)<p>{{ $p }}</p>@endforeach
                    <p><a href="{{ url('contact-prenons-un-cafe') }}">Demander un devis en agence</a></p>
                    @break

                @case ('offre')
                    @php($offre = $page->element)
                    <p>Réf. {{ $offre->refoffer }} · {{ collect([$offre->contract, $offre->jobtype, $offre->workperiods, $offre->salary ?: $offre->salaire_chiffre, $offre->agency, $offre->localisation])->filter()->join(' · ') }}</p>
                    @if ($offre->date_limite)<p>Candidature jusqu'au {{ $offre->date_limite->translatedFormat('j F Y') }}</p>@endif
                    @foreach ([...$texte($offre->abstract), ...$texte($offre->description)] as $p)<p>{{ $p }}</p>@endforeach
                    @if ($offre->qualifications)<h2>Qualifications</h2><p>{{ implode(' ', $texte($offre->qualifications)) }}</p>@endif
                    @if ($offre->advantage)<h2>Avantages</h2><p>{{ implode(' ', $texte($offre->advantage)) }}</p>@endif
                    <p><a href="{{ url('contact-prenons-un-cafe') }}">Candidater à cette offre</a></p>
                    @break

                @case ('marque')
                    @foreach ($texte($page->element->description) as $p)<p>{{ $p }}</p>@endforeach
                    @php($produits = \App\Models\Product::visible()->where('brand', $page->element->name)->orderBy('name')->get(['name', 'urlProduct']))
                    @if ($produits->isNotEmpty())
                        <h2>Produits {{ $page->element->name }}</h2>
                        <ul>@foreach ($produits as $p)<li><a href="{{ url('nos-produits/' . $p->urlProduct) }}">{{ $p->name }}</a></li>@endforeach</ul>
                    @endif
                    @break

                @default
                    <p>{{ $page->resume() }}</p>
                    @switch ($chemin)
                        @case ('actualites')
                        @case ('')
                            @php($articles = \App\Models\Post::visible()->latest()->take($chemin === '' ? 5 : 100)->get(['name', 'urlSEO', 'abstract']))
                            <h2>Actualités</h2>
                            @foreach ($articles as $a)
                                <article><h3><a href="{{ url('actualites/' . $a->urlSEO) }}">{{ $a->name }}</a></h3>
                                    @foreach (array_slice($texte($a->abstract), 0, 1) as $p)<p>{{ $p }}</p>@endforeach</article>
                            @endforeach
                            @break
                        @case ('nos-produits')
                            <ul>@foreach (\App\Models\Product::visible()->orderBy('name')->get(['name', 'brand', 'urlProduct']) as $p)
                                <li><a href="{{ url('nos-produits/' . $p->urlProduct) }}">{{ $p->name }}</a> ({{ $p->brand }})</li>@endforeach</ul>
                            @break
                        @case ('nos-marques')
                            <ul>@foreach (\App\Models\Brand::visible()->orderBy('name')->get(['name', 'urlBrand']) as $b)
                                <li><a href="{{ url('nos-marques/' . $b->urlBrand) }}">{{ $b->name }}</a></li>@endforeach</ul>
                            @break
                        @case ('nous-rejoindre')
                            @forelse (\App\Models\Job::visible()->enCours()->latest()->get() as $offre)
                                <article><h2><a href="{{ url($offre->adresse) }}">{{ $offre->title }}</a></h2>
                                    <p>{{ collect([$offre->contract, $offre->jobtype, $offre->agency, $offre->localisation])->filter()->join(' · ') }}</p>
                                    @foreach ($texte($offre->abstract) as $p)<p>{{ $p }}</p>@endforeach</article>
                            @empty
                                <p>Aucune offre en ce moment : vous pouvez nous envoyer une candidature spontanée.</p>
                            @endforelse
                            @break
                        @case ('conditions-generales-utilisation')
                        @case ('conditions-generales-ventes-professionnels')
                        @case ('conditions-generales-ventes-consommateurs')
                            @foreach ($texte(\App\Models\PageLegale::where('slug', $chemin)->value('contenu')) as $p)<p>{{ $p }}</p>@endforeach
                            @break
                    @endswitch
            @endswitch

            @if ($agences->isNotEmpty())
                <h2>Nos agences</h2>
                @foreach ($agences as $a)
                    <section>
                        <h3>{{ $a->name }} · {{ $a->localisation }}</h3>
                        <p>{{ $a->address }}, {{ str_pad((string) $a->postal_code, 5, '0', STR_PAD_LEFT) }} {{ $a->city }}</p>
                        <p>Téléphone : {{ $a->phone }} · Email : {{ $a->mail }}</p>
                        <p>Lundi au jeudi : {{ $a->hours_week ?: 'fermé' }} · Vendredi : {{ $a->hours_end_week ?: 'fermé' }} · Samedi : {{ $a->hours_weekend ?: 'fermé' }} · Dimanche : fermé</p>
                    </section>
                @endforeach
            @endif
        @endif
    </main>
</div>
