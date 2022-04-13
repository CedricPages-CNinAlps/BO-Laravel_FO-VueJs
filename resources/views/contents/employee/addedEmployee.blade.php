<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'un collaborateur') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center" style="padding-right: 100px; padding-left: 100px">
        @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_COMMERCE'))

            <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
                Nouveau : {{ $newEmployee['last_name'] }} {{ $newEmployee['first_name'] }}
            </h1>

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Informations générales
            </h2>

            <div class="row g-3">
                <div class="col-sm-3">
                    <h3>Equipe</h3>
                    <p class="up rounded-md shadow-md">{{ $newEmployee['teams_id'] }}</p>
                </div>

                <div class="col-sm-3">
                    <h3>Prénom</h3>
                    <p class="up rounded-md shadow-md">{{ $newEmployee['first_name'] }}</p>
                </div>

                <div class="col-sm-3">
                    <h3>Nom</h3>
                    <p class="up rounded-md shadow-md">{{ $newEmployee['last_name'] }}</p>
                </div>

                <div class="col-sm-3">
                    <h3>Fonction</h3>
                    <p class="up rounded-md shadow-md">{{ $newEmployee['function'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Lien du portrait</h3>
                    <p class="up rounded-md shadow-md">{{ $newEmployee['img'] }}</p>
                </div>


                <div class="col-sm-6">
                    <h3>Description du portrait</h3>
                    <p class="up rounded-md shadow-md">{{ $newEmployee['alt'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Visuel</h3>
                    <img class="up rounded-md shadow-md" src="{{ $newEmployee['img'] }}">
                </div>

            </div>

            <hr class="my-5">

            {{--        <section class="text-center" style="padding-right: 100px; padding-left: 100px">--}}
            <div class="row g-3">
                <div class="col-sm-6">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('employees-manage') }}" style="margin-bottom: 40px; color: white"> Retour à la
                        synthèse</a>
                </div>
                <div class="col-sm-6">
                    <a class="btn comeback btn-success" role="button" type="button"
                       href="/bo-groupe-mo/jumbotron/employee/{{$newEmployee['id']}}" style="color: white">Modifier le
                        nouvel
                        ajout</a>
                </div>
                @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_EDITOR') && Auth::user()->role !== env('USER_COMMERCE'))
                    <div class="col-sm-12">
                        <form class="delete-employee" action="/bo-groupe-mo/employee/delete/{{$newEmployee['id']}}"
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
                       href="{{ route('employees-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif

    </section>

</x-app-layout>
