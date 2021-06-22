<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un nouveau jumbotron') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary ml-3" role="button" type="button" href="/bo-groupe-mo/jumbotron/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouveau jumbotron</h1>

        <form class="newJumbotron" method="POST" action="{{ route('added-jumbotron') }}">
            @csrf
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations générales
                </h2>
                <div class="row g-3">

                    <div class="col-sm-6">
                        <x-label for="header_onglets_id" class="form-label">Page de rattachement</x-label>
                        <select name="header_onglets_id" id="header_onglets_id" class="up rounded-md shadow-md">
                            <option value="">Choisir la page de rattachement .....</option>
                            @foreach($onglets as $onglet)
                            <option value="{{$onglet['id']}}">{{$onglet['id']}} - {{$onglet['onglet']}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-6">
                        <x-label for="title" class="form-label">Titre</x-label>
                        <x-input type="text" class="form-control" name="title" placeholder="Titre" required></x-input>
                    </div>

                    <div class="col-sm-12">
                        <x-label for="content" class="form-label">Contenu</x-label>
                        <x-input type="textarea" class="form-control" name="content" placeholder="Contenu" required></x-input>
                    </div>

                    <div class="col-sm-6">
                        <x-label for="img" class="form-label">Lien de l'image</x-label>
                        <x-input type="text" class="form-control" name="img" placeholder="Lien"
                                 required></x-input>
                    </div>

                    <div class="col-sm-6">
                        <x-label for="alt" class="form-label">Description de l'image</x-label>
                        <x-input type="text" class="form-control" name="alt" placeholder="Description"
                                 required></x-input>
                    </div>

                </div>

                <hr class="my-5">

                <p class="validation"><strong>Pour confirmer le nouveau jumbotron, cliquez sur "Ajouter".</strong></p>
                <x-button class="ml-3 btn-success">
                    {{ __('Ajouter') }}
                </x-button>
            </div>
        </form>

    </section>

</x-app-layout>
