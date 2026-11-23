<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter une nouvelle affirmation de contact') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary ml-3" role="button" type="button"
               href="{{ route('servicescontacts-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouvelle affirmation de contact</h1>

            <form class="newJumbotron" method="POST" action="{{ route('added-servicescontacts') }}">
                @csrf
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Informations générales
                    </h2>
                    <div class="row g-3">

                        <div class="col-sm-2">
                            <x-label for="name" class="form-label">Service</x-label>
                            <x-input type="text" class="form-control" name="name" placeholder="Service"
                                     required></x-input>
                        </div>

                        <div class="col-sm-10">
                            <x-label for="affirmation" class="form-label">Affirmation</x-label>
                            <x-input type="text" class="form-control" name="affirmation" placeholder="Affirmation"
                                     required></x-input>
                        </div>
                    </div>

                    <hr class="my-5">

                    <p class="validation"><strong>Pour confirmer la nouvelle affirmation de contact, cliquez sur
                            "Ajouter".</strong></p>

                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Ajouter') }}
                    </x-button>
                </div>
            </form>
        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('dashboard') }}"
                       style="margin-bottom: 40px; color: white">Retour au dashboard</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>

</x-app-layout>
