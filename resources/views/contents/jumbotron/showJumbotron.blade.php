<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface de lecture d\' un jumbotron') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center" style="padding-right: 100px; padding-left: 100px">

        <div class="row g-3">
            <div class="col-sm-12">
                <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('jumbotrons-manage') }}"
                   style="margin-bottom: 40px">Retour à la synthèse</a>
            </div>
        </div>

        <h1 class="font-bold text-xl text-gray-800 leading-tight  mb-3">Jumbotron {{$showJumbotron['name']}} mis à
            jour</h1>

        <h2 class="font-semibold text-l text-gray-800 leading-tight">
            Informations générales
        </h2>

        <div class="row g-3">
            <div class="col-sm-3">
                <h3>Page de rattachement</h3>
                <p class="up rounded-md shadow-md">{{ $showJumbotron['header_onglets_id'] }}</p>
            </div>

            <div class="col-sm-9">
                <h3>Titre</h3>
                <p class="up rounded-md shadow-md">{{ $showJumbotron['title'] }}</p>
            </div>

            <div class="col-sm-12">
                <h3>Contenu</h3>
                <textarea class="up rounded-md shadow-md" id="preview" style="height: 300px; max-width: 1300px">{{ $showJumbotron['content'] }}</textarea>
            </div>

            <div class="col-sm-12">
                <h3>Lien de l'image</h3>
                <p class="up rounded-md shadow-md">{{ $showJumbotron['img'] }}</p>
            </div>


            <div class="col-sm-6">
                <h3>Description de l'image</h3>
                <p class="up rounded-md shadow-md">{{ $showJumbotron['alt'] }}</p>
            </div>

            <div class="col-sm-6">
                <h3>Visuel</h3>
                <img class="up rounded-md shadow-md" src="{{ $showJumbotron['img'] }}">
            </div>

        </div>
    </section>

    <hr class="my-5">

    <div class="row g-3">
        <div class="col-sm-12">
            <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('jumbotrons-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>
        </div>
    </div>
</x-app-layout>
