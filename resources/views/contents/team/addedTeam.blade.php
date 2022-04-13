<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'une équipe') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center" style="padding-right: 100px; padding-left: 100px">
        @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_COMMERCE'))

            <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
                Nouvelle équipe : {{ $newTeam['name'] }}
            </h1>

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Informations générales
            </h2>

            <div class="row g-3">
                <div class="col-sm-12">
                    <h3>Nom de l'équipe</h3>
                    <p class="up rounded-md shadow-md">{{ $newTeam['name'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Description description de l'image</h3>
                    <p class="up rounded-md shadow-md">{{ $newTeam['alt'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Lien de l'image</h3>
                    <p class="up rounded-md shadow-md">{{ $newTeam['img'] }}</p>
                </div>

                <div class="col-sm-12">
                    <h3>Visuel</h3>
                    <img class="up rounded-md shadow-md" src="{{ $newTeam['img'] }}">
                </div>

            </div>

            <hr class="my-5">

            <div class="row g-3">
                <div class="col-sm-6">
                    <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('teams-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>
                <div class="col-sm-6">
                    <a class="btn comeback btn-success" role="button" type="button"
                       href="/bo-groupe-mo/team/edit/{{$newTeam['id']}}" style="color: white">Modifier le nouvel
                        ajout</a>
                </div>
                @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_EDITOR') && Auth::user()->role !== env('USER_COMMERCE'))
                    <div class="col-sm-12">
                        <form class="delete-team" action="/bo-groupe-mo/team/delete/{{$newTeam['id']}}"
                              method="post">
                            @method('DELETE')
                            @csrf
                            <x-button class="btn btn-danger" type="submit"
                                      style="color: white">{{ __('Supprimer') }}</x-button>
                        </form>
                    </div>
                @endif
            </div>

        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('teams-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>

</x-app-layout>
