<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Inferface de lecture de mail') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

        <div class="row g-3">
            <div class="col-sm-12">
                <a class="comeback btn btn-primary" role="button" type="button"
                   href="{{ route('archives-manage') }}"
                   style="margin-bottom: 40px">Retour à la synthèse</a>
            </div>
        </div>

        <h2>Mail reçu
            le {{ $showArchive['created_at'] }}</h2><br>

        <div class="row g-3">
            <div class="col-sm-6">
                <h3>Contact :</h3>
                <p class="up rounded-md shadow-md">{{ $showArchive['gender'] }} {{ $showArchive['firstname'] }} {{ $showArchive['lastname'] }}
                    de la société {{ $showArchive['company'] }}</p>
            </div>

            <div class="col-sm-6">
                <h3>Coordonnées :</h3>
                <p class="up rounded-md shadow-md">Mail : {{ $showArchive['email'] }} -
                    Tel: {{ $showArchive['mobilePhone'] }}</p>
            </div>

        </div>

        <hr class="my-5">

        <div class="row g-3">
            <div class="col-sm-4">
                <h3>Destinataire :</h3>
                <p class="up rounded-md shadow-md">{{ $showArchive['agences'] }}
                    service {{ $showArchive['service'] }}</p>
            </div>

            <div class="col-sm-8">
                <h3>Object :</h3>
                <p class="up rounded-md shadow-md">
                    @if($showArchive['affirmation'] !== null && $showArchive['subject'] === null)
                        {{ $showArchive['affirmation'] }}
                    @elseif($showArchive['affirmation'] !== null && $showArchive['subject'] !== null)
                        {{ $showArchive['affirmation'] . ' - ' . $showArchive['subject']}}
                    @else
                        {{ $showArchive['subject'] }}
                    @endif
                </p>
            </div>

            <div class="col-sm-12">
                <h3>Message :</h3>
                <textarea class="up rounded-md shadow-md" id="preview"
                          style="height: 500px; max-width: 1300px">{{ $showArchive['message'] }}</textarea>
            </div>

        </div>

        <hr class="my-5">

        @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_EDITOR') && Auth::user()->role !== env('USER_COMMERCE') && Auth::user()->role !== env('USER_RH'))
            <div class="container text-center">
                <p class="caution"><strong>Si vous voulez supprimer définitivement le contact à la suite d'une requête
                        client, cliquez sur "Supprimer".</strong></p>
                <form class="delete-content" action="/bo-groupe-mo/contactsaved/delete/{{$showArchive['id']}}"
                      method="post">
                    @method('DELETE')
                    @csrf
                    <x-button class="ml-3 btn btn-danger" type="submit"
                              style="color: white">{{ __('Supprimer') }}</x-button>
                </form>
            </div>
        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('archives-manage') }}"
                       style="margin-bottom: 40px">Retour à la synthèse</a>
                </div>
            </div>
        @endif

    </section>


</x-app-layout>
