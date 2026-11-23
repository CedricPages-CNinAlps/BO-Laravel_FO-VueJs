<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'une agence') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
                Nouvel agence : {{ $newAgence['name'] }}
            </h1>

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Informations générales
            </h2>

            <div class="row g-3">
                <div class="col-sm-6">
                    <h3>Nom de l'agence</h3>
                    <p class="up rounded-md shadow-md">{{ $newAgence['name'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Localisation de l'agence</h3>
                    <p class="up rounded-md shadow-md">{{ $newAgence['localisation'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Latitude</h3>
                    <p class="up rounded-md shadow-md">{{ $newAgence['latitude'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Longitude</h3>
                    <p class="up rounded-md shadow-md">{{ $newAgence['longitude'] }}</p>
                </div>
            </div>

            <hr class="my-5">

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Coordonnées de l'agence
            </h2>

            <div class="row g-3">
                <div class="col-sm-6">
                    <h3>Téléphone</h3>
                    <p class="up rounded-md shadow-md">{{ $newAgence['phone'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Email</h3>
                    <p class="up rounded-md shadow-md">{{ $newAgence['mail'] }}</p>
                </div>

                <div class="col-sm-12">
                    <h3>Address</h3>
                    <p class="up rounded-md shadow-md">{{ $newAgence['address'] }}</p>
                </div>

                <div class="col-sm-4">
                    <h3>Code postal</h3>
                    <p class="up rounded-md shadow-md">{{ $newAgence['postal_code'] }}</p>
                </div>

                <div class="col-sm-4">
                    <h3>Ville</h3>
                    <p class="up rounded-md shadow-md">{{ $newAgence['city'] }}</p>
                </div>


                <div class="col-sm-4">
                    <h3>Pays</h3>
                    <p class="up rounded-md shadow-md">{{ $newAgence['country'] }}</p>
                </div>
            </div>

            <hr class="my-5">

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Horaires d'ouverture de l'agence
            </h2>

            <div class="row g-3">
                <div class="col-sm-4">
                    <h3>Du lundi au jeudi</h3>
                    <p class="up rounded-md shadow-md">{{ $newAgence['hours_week'] }}</p>
                </div>

                <div class="col-sm-4">
                    <h3>Du vendredi</h3>
                    <p class="up rounded-md shadow-md">{{ $newAgence['hours_end_week'] }}</p>
                </div>

                <div class="col-sm-4">
                    <h3>Du samedi</h3>
                    <p class="up rounded-md shadow-md">{{ $newAgence['hours_weekend'] }}</p>
                </div>

                <hr class="my-5">

                <h2 class="font-semibold text-l text-gray-800 leading-tight">
                    Horaires d'ouverture de l'agence
                </h2>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <h3>Description</h3>
                        <p class="up rounded-md shadow-md">{{ $newAgence['alt'] }}</p>
                    </div>

                    <div class="col-sm-6">
                        <h3>Lien du logo</h3>
                        <p class="up rounded-md shadow-md">{{ $newAgence['logo'] }}</p>
                    </div>

                    <div class="col-sm-12">
                        <h3>Visuel</h3>
                        <img class="up rounded-md shadow-md" src="{{ $newAgence['logo'] }}">
                    </div>

                </div>

                <hr class="my-5">

                <div class="row g-3">
                    <div class="col-sm-6">
                        <a class="comeback btn btn-primary" role="button" type="button"
                           href="{{ route('agence-manage') }}"
                           style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                    </div>
                    <div class="col-sm-6">
                        <a class="btn comeback btn-success" role="button" type="button"
                           href="/bo-groupe-mo/agence/edit/{{$newAgence['id']}}" style="color: white">Modifier le nouvel
                            ajout</a>
                    </div>
                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                        <div class="col-sm-12">
                            <form class="delete-agence" action="/bo-groupe-mo/agence/delete/{{$newAgence['id']}}"
                                  method="post">
                                @method('DELETE')
                                @csrf
                                <x-button class="btn btn-danger" type="submit"
                                          style="color: white">{{ __('Supprimer') }}</x-button>
                            </form>
                        </div>
                    @endif
                </div>

            </div>
        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('agence-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif

    </section>

</x-app-layout>
