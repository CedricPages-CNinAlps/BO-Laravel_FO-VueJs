<x-app-layout>
    <x-slot name="header">
        <h2>{{ __('Référencement') }}</h2>
    </x-slot>

    <form action="{{ route('seo-update') }}" method="post" class="text-start" id="form-seo">
        @method('PUT')
        @csrf
        <div class="bo-entete-page">
            <p class="text-secondary mb-0">Titre et description affichés par Google pour les pages fixes du site. Articles, marques et produits utilisent ceux de leur fiche.<br>
                Un champ vidé reprend la valeur d'origine.</p>
            <button type="submit" class="btn btn-success">Enregistrer</button>
        </div>

        @foreach ($defauts as $chemin => $defaut)
            @php($i = $loop->index)
            <div class="bo-carte mb-3">
                <div class="row g-3 align-items-start">
                    <div class="col-lg-7">
                        <h3>{{ $defaut['libelle'] }} <a class="small fw-normal" href="{{ url($chemin) }}" target="_blank" rel="noopener">/{{ $chemin }} ↗</a></h3>
                        <label class="form-label" for="titre-{{ $i }}">Titre <span class="text-secondary fw-normal">(précédé de « Groupe MO - », 70 caractères au plus)</span></label>
                        <input class="form-control" id="titre-{{ $i }}" name="pages[{{ $i }}][titre]" maxlength="70" placeholder="{{ $defaut['titre'] }}"
                               value="{{ old("pages.$i.titre", $valeurs[$chemin]['titre']) }}" data-apercu="{{ $i }}">
                        <label class="form-label mt-2" for="description-{{ $i }}">Description <span class="text-secondary fw-normal">(environ 155 caractères affichés)</span></label>
                        <textarea class="form-control" id="description-{{ $i }}" name="pages[{{ $i }}][description]" rows="2" maxlength="300"
                                  placeholder="{{ $defaut['description'] }}" data-apercu="{{ $i }}">{{ old("pages.$i.description", $valeurs[$chemin]['description']) }}</textarea>
                    </div>
                    <div class="col-lg-5">
                        <div class="apercu-google" id="apercu-{{ $i }}" aria-label="Aperçu dans Google">
                            <div class="apercu-google__url">{{ preg_replace('#^https?://#', '', url($chemin)) }}</div>
                            <div class="apercu-google__titre"></div>
                            <div class="apercu-google__desc"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </form>

    <style>
        .apercu-google { font-family: Arial, sans-serif; background: #fff; border: 1px solid var(--trait); border-radius: 12px; padding: 14px 16px; }
        .apercu-google__url { font-size: 12px; color: #4d5156; }
        .apercu-google__titre { font-size: 19px; color: #1a0dab; margin: 2px 0; line-height: 1.3; }
        .apercu-google__desc { font-size: 14px; color: #4d5156; line-height: 1.45; }
    </style>
    <script @nonce>
        // Aperçu du résultat Google, coupé comme Google le ferait (≈ 60 caractères de titre, 155 de description).
        document.querySelectorAll('#form-seo [data-apercu]').forEach(champ => {
            const i = champ.dataset.apercu, apercu = document.getElementById('apercu-' + i)
            const titre = document.getElementById('titre-' + i), desc = document.getElementById('description-' + i)
            const coupe = (t, n) => t.length > n ? t.slice(0, n - 1).trimEnd() + '…' : t
            const maj = () => {
                apercu.querySelector('.apercu-google__titre').textContent = coupe('Groupe MO - ' + (titre.value || titre.placeholder), 60)
                apercu.querySelector('.apercu-google__desc').textContent = coupe(desc.value || desc.placeholder, 155)
            }
            champ.addEventListener('input', maj)
            maj()
        })
    </script>
</x-app-layout>
