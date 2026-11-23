<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'un pilier') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
                Nouveau pilier : {{ $newPillar['name'] }}
            </h1>

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Informations générales
            </h2>

            <div class="row g-3">
                <div class="col-sm-12">
                    <h3>Nom du pilier</h3>
                    <p class="up rounded-md shadow-md">{{ $newPillar['name'] }}</p>
                </div>

                <div class="col-sm-12">
                    <h3>Description du pilier</h3>
                    <textarea class="up rounded-md shadow-md" id="preview"
                              style="height: 1000px; max-width: 1300px">{{ $newPillar['description'] }}</textarea>
                </div>

                <div class="col-sm-12">
                    <h3>Lien de l'image</h3>
                    <p class="up rounded-md shadow-md">{{ $newPillar['img'] }}</p>
                </div>


                <div class="col-sm-6">
                    <h3>Description de l'image</h3>
                    <p class="up rounded-md shadow-md">{{ $newPillar['alt'] }}</p>
                </div>

                <div class="col-sm-6">
                    <h3>Visuel</h3>
                    <img class="up rounded-md shadow-md" src="{{ $newPillar['img'] }}">
                </div>

            </div>

            <hr class="my-5">

            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('pillars-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>
                <div class="col-sm-12">
                    <a class="btn comeback btn-success" role="button" type="button"
                       href="/bo-groupe-mo/pillar/edit/{{$newPillar['id']}}" style="color: white">Modifier le nouvel
                        ajout</a>
                </div>
                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                    <div class="col-sm-12">
                        <form class="delete-pillar" action="/bo-groupe-mo/pillar/delete/{{$newPillar['id']}}"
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
                       href="{{ route('pillars-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif

    </section>

</x-app-layout>
