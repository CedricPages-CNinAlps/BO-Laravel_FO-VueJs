<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface de lecture d\'une offre d\'emploi') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

        <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
            Référence offre de poste: {{ $showJob['refoffer'] }}
        </h1>

        <div class="row g-3">
            <div class="col-sm-12">
                <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('jobs-manage') }}"
                   style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
            </div>
        </div>

        <h2 class="font-semibold text-l text-gray-800 leading-tight">
            Informations générales
        </h2>

        <div class="row g-3">
            <div class="col-sm-12">
                <h5>Titre du poste</h5>
                <p>{{$showJob['title']}}</p>
            </div>

            <hr class="my-5">

            <div class="col-sm-2">
                <h5>Agence</h5>
                <p>{{$showJob['agency']}}</p>
            </div>

            <div class="col-sm-2">
                <h5>Localisation</h5>
                <p>{{$showJob['localisation']}}</p>
            </div>

            <div class="col-sm-2">
                <h5>Salaire</h5>
                <p>{{$showJob['salary']}}</p>
                @if ($showJob->salaire_chiffre)<p class="small text-secondary">Pour Google : {{ $showJob->salaire_chiffre }}</p>@endif
            </div>

            <div class="col-sm-2">
                <h5>Date limite</h5>
                <p>{{ $showJob->date_limite?->translatedFormat('j F Y') ?? 'Aucune' }}</p>
            </div>

            <div class="col-sm-2">
                <h5>Type de contrat</h5>
                <p>{{$showJob['contract']}}</p>
            </div>

            <div class="col-sm-2">
                <h5>Type de poste</h5>
                <p>{{$showJob['jobtype']}}</p>
            </div>

            <div class="col-sm-2">
                <h5>Volume horaire</h5>
                <p>{{$showJob['workperiods']}}</p>
            </div>

            <div class="col-sm-6">
                <h5>Qualifications</h5>
                <p>{{$showJob['qualifications']}}</p>
            </div>

            <div class="col-sm-6">
                <h5>Avantages</h5>
                <p>{{$showJob['advantage']}}</p>
            </div>

            <hr class="my-5">

            <div class="col-sm-12">
                <h5>Résumé du poste</h5>
                <textarea type="textarea" id="preview" class="form-control" name="abstract"
                          placeholder="Résumé du poste"
                          style="height: 400px; max-width: 1300px"
                >{{$showJob['abstract']}}</textarea>
            </div>

            <div class="col-sm-12">
                <h5>Description du poste</h5>
                <textarea type="textarea" id="preview" class="form-control" name="description"
                          placeholder="Description du poste"
                          style="height: 800px; max-width: 1300px"
                >{{$showJob['description']}}</textarea>
            </div>
        </div>

        <hr class="my-5">

        <div class="row g-3">
            <div class="col-sm-12">
                <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('jobs-manage') }}"
                   style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
            </div>
        </div>
    </section>

</x-app-layout>
