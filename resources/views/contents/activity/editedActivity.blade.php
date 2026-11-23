<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation de modification de d\' une activité') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

        <div class="row g-3">
            <div class="col-sm-6">
                <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('activity-manage') }}"
                   style="margin-bottom: 40px">Retour à la synthèse</a>
            </div>
            <div class="col-sm-6">
                <a class="btn comeback btn-success" role="button" type="button"
                   href="/bo-groupe-mo/activity/edit/{{$updateActivity['id']}}">Modifier l'activité</a>
            </div>
        </div>

            <h1 class="font-bold text-xl text-gray-800 leading-tight  mb-3">Activité {{$updateActivity['name']}} mis à
                jour</h1>

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Informations générales
            </h2>

            <div class="row g-3">
                <div class="col-sm-12">
                    <h3>Nom de l'activité</h3>
                    <p class="up rounded-md shadow-md">{{ $updateActivity['name'] }}</p>
                </div>

                <div class="col-sm-12">
                    <h3>Description</h3>
                    <textarea class="up rounded-md shadow-md" id="preview" style="height: 1000px; max-width: 1300px">{{ $updateActivity['description'] }}</textarea>
                </div>

                <div class="col-sm-12">
                    <h3>Lien de l'image</h3>
                    <p class="up rounded-md shadow-md">{{ $updateActivity['img'] }}</p>
                </div>


                <div class="col-sm-6">
                    <h3>Description de l'image</h3>
                    <p class="up rounded-md shadow-md">{{ $updateActivity['alt'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Visuel</h3>
                    <img class="up rounded-md shadow-md" src="{{ $updateActivity['img'] }}">
                </div>

            </div>

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Informations complémentaires
            </h2>

            <div class="row g-3">
                @if($updateActivity['homeName'] !== null)
                <div class="col-sm-12">
                    <h3>Nom de l'activité pour la home page</h3>
                    <p class="up rounded-md shadow-md">{{ $updateActivity['homeName'] }}</p>
                </div>
                @endif

                @if($updateActivity['homeImg'] !== null)
                <div class="col-sm-12">
                    <h3>Lien de l'image pour la home page</h3>
                    <p class="up rounded-md shadow-md">{{ $updateActivity['homeImg'] }}</p>
                </div>
                @endif

                @if($updateActivity['homeAlt'] !== null)
                <div class="col-sm-6">
                    <h3>Description de l'image pour la home page</h3>
                    <p class="up rounded-md shadow-md">{{ $updateActivity['homeAlt'] }}</p>
                </div>
                @endif

                @if($updateActivity['homeImg'] !== null)
                <div class="col-sm-6">
                    <h3>Visuel pour la home page</h3>
                    <img class="up rounded-md shadow-md" src="{{ $updateActivity['homeImg'] }}">
                </div>
                @endif
            </div>

            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
            <hr class="my-5">

            <div class="container text-center">
                <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
                <form class="delete-Activity" action="/bo-groupe-mo/activity/delete/{{$updateActivity['id']}}"
                      method="post">
                    @method('DELETE')
                    @csrf
                    <x-button class="ml-3 btn btn-danger" type="submit" style="color: white">{{ __('Supprimer') }}</x-button>
                </form>
            </div>
            @endif

        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('activity-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>


</x-app-layout>
