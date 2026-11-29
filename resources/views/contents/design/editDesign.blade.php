<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Charte graphique du site') }}
        </h2>
    </x-slot>

    <section class="boGroupe design-reglages container text-left">
        <p class="mb-4">Polices, tailles des textes, couleurs et boutons du site public. Les valeurs de départ sont celles de la
            charte graphique du Groupe MO. Un enregistrement est <strong>en ligne immédiatement</strong> pour tous les visiteurs.</p>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        <form id="form-design" action="{{ route('design-update') }}" method="post">
            @method('PUT')
            @csrf

            <div class="row g-4">
                <div class="col-lg-7">
                    @foreach ($groupes as $titre => $reglages)
                        <fieldset class="carte-reglages mb-4">
                            <legend>{{ $titre }}</legend>
                            <div class="row g-3">
                                @foreach ($reglages as $cle => $def)
                                    @php($valeur = old($cle, $valeurs[$cle]))
                                    <div class="{{ $def['type'] === 'oui_non' ? 'col-12' : 'col-sm-6' }}">
                                        @switch($def['type'])
                                            @case('couleur')
                                                <label class="form-label" for="{{ $cle }}">{{ $def['libelle'] }}</label>
                                                <div class="input-group">
                                                    <input type="color" class="form-control form-control-color" id="{{ $cle }}-choix"
                                                           value="{{ $valeur }}" data-relie="{{ $cle }}" aria-label="{{ $def['libelle'] }} (nuancier)">
                                                    <input type="text" class="form-control" id="{{ $cle }}" name="{{ $cle }}" value="{{ $valeur }}"
                                                           pattern="#[0-9a-fA-F]{6}" maxlength="7" required data-var="{{ $cle }}">
                                                </div>
                                                @break
                                            @case('taille')
                                                <label class="form-label" for="{{ $cle }}">{{ $def['libelle'] }}</label>
                                                <div class="input-group">
                                                    <input type="number" class="form-control" id="{{ $cle }}" name="{{ $cle }}" value="{{ $valeur }}"
                                                           min="{{ $def['min'] }}" max="{{ $def['max'] }}" step="1" required data-var="{{ $cle }}">
                                                    <span class="input-group-text">px</span>
                                                </div>
                                                @break
                                            @case('police')
                                                <label class="form-label" for="{{ $cle }}">{{ $def['libelle'] }}</label>
                                                <select class="form-select" id="{{ $cle }}" name="{{ $cle }}" data-var="{{ $cle }}">
                                                    @foreach ($polices as $id => $police)
                                                        <option value="{{ $id }}" data-pile="{{ $police['pile'] }}" @selected($valeur === $id)>{{ $police['nom'] }}</option>
                                                    @endforeach
                                                </select>
                                                @break
                                            @case('graisse')
                                                <label class="form-label" for="{{ $cle }}">{{ $def['libelle'] }}</label>
                                                <select class="form-select" id="{{ $cle }}" name="{{ $cle }}" data-var="{{ $cle }}">
                                                    @foreach ([400 => 'Normal', 500 => 'Moyen', 600 => 'Demi-gras', 700 => 'Gras (charte)', 800 => 'Très gras'] as $g => $nom)
                                                        <option value="{{ $g }}" @selected((int) $valeur === $g)>{{ $nom }}</option>
                                                    @endforeach
                                                </select>
                                                @break
                                            @case('oui_non')
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" role="switch" id="{{ $cle }}" name="{{ $cle }}" value="1"
                                                           @checked($valeur) data-var="{{ $cle }}">
                                                    <label class="form-check-label" for="{{ $cle }}">{{ $def['libelle'] }}</label>
                                                </div>
                                                @break
                                        @endswitch
                                        @isset($def['aide'])
                                            <div class="form-text">{{ $def['aide'] }}</div>
                                        @endisset
                                        <div class="form-text text-danger d-none" data-contraste="{{ $cle }}"></div>
                                    </div>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach
                </div>

                <div class="col-lg-5">
                    <div class="apercu-sticky">
                        <p class="form-label mb-2">Aperçu</p>
                        <div id="apercu" class="apercu" aria-label="Aperçu des réglages">
                            <div class="apercu__sombre">
                                <span class="apercu__sur">Sur-titre</span>
                                <div class="apercu__h1">Titre H1</div>
                                <p class="apercu__lead">Sous-titre sur fond sombre.</p>
                            </div>
                            <div class="apercu__clair">
                                <div class="apercu__h2">Titre de section</div>
                                <p class="apercu__lead apercu__texte-2">Chapeau de la section, en texte secondaire.</p>
                                <div class="apercu__h3">Titre de bloc H3</div>
                                <p class="apercu__texte">Texte courant du site, avec <a href="#" onclick="return false">un lien</a> au milieu de la phrase.</p>
                                <span class="apercu__bouton">Nous contacter</span>
                            </div>
                            <div class="apercu__fond">
                                <p class="apercu__texte">Section alternée.</p>
                                <span class="apercu__badge apercu__badge--jaune">Accent jaune</span>
                                <span class="apercu__badge apercu__badge--rouge">Accent rouge</span>
                            </div>
                        </div>
                        <p class="form-text">Aperçu à 60 % de la taille réelle des titres.</p>

                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <button type="submit" class="btn btn-success">Enregistrer et mettre en ligne</button>
                            <a class="btn btn-outline-secondary" href="{{ url('/') }}" target="_blank" rel="noopener">Voir le site</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <form action="{{ route('design-reset') }}" method="post" class="mt-2 mb-5"
              onsubmit="return confirm('Remettre toutes les valeurs de la charte graphique ? Les réglages actuels seront perdus.')">
            @method('DELETE')
            @csrf
            <button type="submit" class="btn btn-outline-danger">Revenir à la charte graphique</button>
        </form>
    </section>

    <style>
        .design-reglages legend { font-size: 1.1rem; font-weight: 700; margin-bottom: .75rem; }
        .carte-reglages { background: #fff; border: 1px solid var(--trait); border-radius: var(--r-moyen); padding: 1.25rem; }
        .apercu-sticky { position: sticky; top: 1rem; }
        .apercu { --a-police: var(--police); --a-police-titres: var(--police-titres); border: 1px solid var(--trait); border-radius: var(--r-moyen); overflow: hidden; font-family: var(--a-police); }
        .apercu > div { padding: 1.25rem; }
        .apercu__sombre { background: var(--a-encre); color: #fff; }
        .apercu__clair { background: #fff; }
        .apercu__fond { background: var(--a-fond); }
        .apercu__sur { font-size: .75rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: var(--vert-vif); }
        .apercu__h1, .apercu__h2, .apercu__h3 { font-family: var(--a-police-titres); font-weight: var(--a-graisse); line-height: 1.1; margin: .25rem 0 .5rem; }
        .apercu__h1 { font-size: calc(var(--a-h1) * .6); }
        .apercu__h2 { font-size: calc(var(--a-h2) * .6); text-transform: var(--a-casse-h2); color: var(--a-titre); }
        .apercu__h3 { font-size: calc(var(--a-h3) * .6); color: var(--a-titre); }
        .apercu__lead { font-size: var(--a-lead); margin: 0 0 .75rem; }
        .apercu__texte { font-size: var(--a-texte); color: var(--a-couleur-texte); margin: 0 0 .75rem; }
        .apercu__texte-2 { color: var(--a-texte-2); }
        .apercu__sombre .apercu__lead { color: rgba(255,255,255,.8); }
        .apercu a { color: var(--a-liens); font-weight: 600; }
        .apercu__bouton { display: inline-block; padding: .7rem 1.4rem; font-weight: 700; background: var(--a-bouton-fond); color: var(--a-bouton-texte); border-radius: var(--a-arrondi); text-transform: var(--a-casse-bouton); }
        .apercu__badge { display: inline-block; padding: .25rem .7rem; border-radius: 999px; font-size: .75rem; font-weight: 700; }
        .apercu__badge--jaune { background: var(--a-jaune); color: #15132e; }
        .apercu__badge--rouge { background: var(--a-rouge); color: #fff; }
    </style>

    <script>
        // Aperçu en direct et contrôle du contraste (WCAG AA : 4,5:1 pour le texte courant, 3:1 pour les grands titres).
        (() => {
            const form = document.getElementById('form-design');
            const apercu = document.getElementById('apercu');
            const champ = cle => form.elements[cle];
            const val = cle => champ(cle).type === 'checkbox' ? champ(cle).checked : champ(cle).value;
            const hex = v => /^#[0-9a-fA-F]{6}$/.test(v);
            const lum = h => {
                const c = [1, 3, 5].map(i => parseInt(h.substr(i, 2), 16) / 255).map(x => x <= .03928 ? x / 12.92 : ((x + .055) / 1.055) ** 2.4);
                return .2126 * c[0] + .7152 * c[1] + .0722 * c[2];
            };
            const ratio = (a, b) => { const [x, y] = [lum(a), lum(b)].sort((m, n) => n - m); return (x + .05) / (y + .05); };
            const contrastes = [
                ['couleur_texte', () => '#ffffff', 4.5, 'texte sur fond blanc'],
                ['couleur_texte_2', () => '#ffffff', 4.5, 'texte sur fond blanc'],
                ['couleur_liens', () => '#ffffff', 4.5, 'liens sur fond blanc'],
                ['couleur_titres', () => '#ffffff', 3, 'grands titres sur fond blanc'],
                ['bouton_texte', () => val('bouton_fond'), 4.5, 'texte du bouton sur son fond'],
                ['couleur_fond_sombre', () => '#ffffff', 4.5, 'texte blanc sur ce fond'],
            ];
            const police = cle => champ(cle).selectedOptions[0].dataset.pile;

            function maj() {
                const s = apercu.style, px = cle => val(cle) + 'px';
                s.setProperty('--a-police', police('police_texte'));
                s.setProperty('--a-police-titres', police('police_titres'));
                s.setProperty('--a-h1', px('taille_h1')); s.setProperty('--a-h2', px('taille_h2')); s.setProperty('--a-h3', px('taille_h3'));
                s.setProperty('--a-lead', px('taille_sous_titre')); s.setProperty('--a-texte', px('taille_texte'));
                s.setProperty('--a-graisse', val('graisse_titres'));
                s.setProperty('--a-casse-h2', val('h2_majuscules') ? 'uppercase' : 'none');
                s.setProperty('--a-casse-bouton', val('bouton_majuscules') ? 'uppercase' : 'none');
                s.setProperty('--a-arrondi', px('bouton_arrondi'));
                for (const [cle, nom] of [['couleur_titres', 'titre'], ['couleur_texte', 'couleur-texte'], ['couleur_texte_2', 'texte-2'], ['couleur_liens', 'liens'],
                    ['couleur_fond_sombre', 'encre'], ['couleur_fond_alterne', 'fond'], ['couleur_accent_1', 'jaune'], ['couleur_accent_2', 'rouge'],
                    ['bouton_fond', 'bouton-fond'], ['bouton_texte', 'bouton-texte']]) {
                    if (hex(val(cle))) s.setProperty('--a-' + nom, val(cle));
                }
                for (const [cle, fond, mini, quoi] of contrastes) {
                    const note = form.querySelector(`[data-contraste="${cle}"]`);
                    const ok = !hex(val(cle)) || !hex(fond()) || ratio(val(cle), fond()) >= mini;
                    note.classList.toggle('d-none', ok);
                    if (!ok) note.textContent = `Contraste ${ratio(val(cle), fond()).toFixed(2).replace('.', ',')}:1 pour ${quoi} : peu lisible (minimum conseillé ${String(mini).replace('.', ',')}:1).`;
                }
            }

            // Nuancier ↔ champ texte
            form.querySelectorAll('[data-relie]').forEach(nuancier => {
                const texte = champ(nuancier.dataset.relie);
                nuancier.addEventListener('input', () => { texte.value = nuancier.value; maj(); });
                texte.addEventListener('input', () => { if (hex(texte.value)) nuancier.value = texte.value.toLowerCase(); });
            });
            form.addEventListener('input', maj);
            form.addEventListener('change', maj);
            maj();
        })();
    </script>
</x-app-layout>
