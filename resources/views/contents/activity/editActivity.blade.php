<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'une activité') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/activity/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Activité {{$editActivity['name']}} édition</h1>

        <form class="manage-activity" action="/bo-groupe-mo/activity/update/{{$editActivity['id']}}" method="post">
            {{ method_field('PUT') }}
            @csrf

            <div>

                <h2 class="font-semibold text-l text-gray-800 leading-tight">
                    Informations générales
                </h2>

                <div class="row g-3">
                    <div class="col-sm-12">
                        <h5>Nom de l'activité</h5>
                        <x-input type="text" class="form-control" name="name" placeholder="Nom de l'activité"
                                 value="{{$editActivity['name']}}" required></x-input>
                    </div>

                    <div class="col-sm-12">
                        <h5>Description</h5>
                        <p style="color: red"><i>Attention pour l'ajout de medias et/ou images, seul le lien fournie dans les onglets "Images" et "Video" et utilisable, import extérieur bloqué</i></p>
                        <textarea type="text"
                                  data-id="{{ $editActivity->id }}"
                                  data-type="{{ get_class($editActivity) }}"
                                  data-url="{{ route('attachments.store') }}"
                                  class="form-control"
                                  id="editor"
                                  name="description" placeholder="Description"
                                 value="{{$editActivity['description']}}" required style="height: 350px">{{$editActivity['description']}}</textarea>
                    </div>
                </div>

                <hr class="my-5">

                <p class="validation"><strong>Après tous changements</strong> dans les champs d'informations,<strong>cliquez
                        sur
                        "Mettre à jour"</strong>.</p>
                <x-button class="ml-3 btn-success" style="color: white">
                    {{ __('Mettre à jour') }}
                </x-button>
            </div>
        </form>
        <div class="container text-center">
            <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
            <form class="delete-Activity" action="/bo-groupe-mo/activity/delete/{{$editActivity['id']}}"
                  method="post">
                @method('DELETE')
                @csrf
                <x-button class="ml-3 btn btn-danger" type="submit" style="color: white">{{ __('Supprimer') }}</x-button>
            </form>
        </div>
    </section>
</x-app-layout>
