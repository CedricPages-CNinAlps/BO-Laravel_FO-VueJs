<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter une nouvelle activité') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary ml-3" role="button" type="button" href="{{ route('activity-manage') }}"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouvelle activity</h1>

        <form class="newActivity" method="post" action="{{ route('added-activity') }}">
            @csrf
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Informations générales
                </h2>
                <div class="row g-3">
                    <div class="col-sm-12">
                        <x-label for="name" class="form-label">Nom de l'activité</x-label>
                        <x-input type="text" class="form-control" name="name" placeholder="Nom de l'activité"
                                 required></x-input>
                    </div>

                    <div class="col-sm-12">
                        <x-label for="description" class="form-label">Description</x-label>
                        <p style="color: red"><i>Attention pour l'ajout de medias et/ou images, seul le lien fournie
                                dans les onglets "Images" et "Video" et utilisable, import extérieur bloqué</i></p>
                        <textarea type="textarea" id="editor"
                                  class="form-control" name="description" placeholder="Description"
                                  required style="height: 350px"></textarea>
                    </div>

                </div>
            </div>

            <hr class="my-5">

            <p class="validation"><strong>Pour confirmer la nouvelle activité, cliquez sur "Ajouter".</strong></p>
            <x-button class="ml-3 btn-success" style="color: white">
                {{ __('Ajouter') }}
            </x-button>

        </form>

    </section>

</x-app-layout>
