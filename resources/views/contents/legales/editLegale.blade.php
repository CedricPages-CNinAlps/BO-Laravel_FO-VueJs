<x-app-layout>
    <x-slot name="header">
        <h2>{{ $page->titre }}</h2>
    </x-slot>

    <form action="{{ route('legales-update', $page->id) }}" method="post" enctype="multipart/form-data" class="text-start">
        @method('PUT')
        @csrf
        <div class="bo-entete-page">
            <a class="btn btn-outline-secondary" href="{{ route('legales-manage') }}">← Pages légales</a>
            <button type="submit" class="btn btn-success">Enregistrer et mettre en ligne</button>
        </div>

        <div class="bo-carte mb-3">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label" for="titre">Titre</label>
                    <input class="form-control" id="titre" name="titre" maxlength="255" required value="{{ old('titre', $page->titre) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="en_vigueur">En vigueur au</label>
                    <input class="form-control" id="en_vigueur" name="en_vigueur" maxlength="60" required value="{{ old('en_vigueur', $page->en_vigueur) }}">
                    <div class="form-text">Texte libre, ex. « 1er janvier 2024 ».</div>
                </div>
                <div class="col-md-8">
                    <label class="form-label" for="pdf">Version PDF à télécharger</label>
                    <input class="form-control" type="file" id="pdf" name="pdf" accept="application/pdf">
                    <div class="form-text">
                        @if ($page->pdf)
                            Actuelle : <a href="{{ $page->pdf }}" target="_blank" rel="noopener">{{ $page->pdf }}</a>. Un nouveau fichier la remplace.
                        @else
                            Aucune pour l'instant.
                        @endif
                        PDF, 10 Mo au plus.
                    </div>
                </div>
                @if ($page->pdf)
                    <div class="col-md-4 d-flex align-items-end">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="retirer_pdf" name="retirer_pdf" value="1">
                            <label class="form-check-label" for="retirer_pdf">Ne plus proposer de PDF</label>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="bo-carte">
            <label class="form-label" for="editor">Texte</label>
            <p class="form-text mt-0">Chaque « Titre 2 » commence un nouvel article, repris dans le sommaire de la page.</p>
            <textarea id="editor" name="contenu" rows="30">{{ old('contenu', $page->contenu) }}</textarea>
        </div>
    </form>
</x-app-layout>
