<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation d\'ajout d\'un contenu') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <h1 class="font-semibold text-xl text-gray-800 leading-tight mb-3">
                Nouveau contenu
            </h1>

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Informations générales
            </h2>

            <div class="row g-6">
                <div class="col-sm-3">
                    <h3>Page de rattachement</h3>
                    @foreach($onglets as $onglet)
                        @if($newContent['header_onglets_id'] == $onglet['id'])
                            <p class="up rounded-md shadow-md">{{ $newContent['header_onglets_id'] }}
                                - {{$onglet['onglet']}}</p>
                        @endif
                    @endforeach
                </div>

                <div class="col-sm-9">
                    <h3>Zone de rattachement</h3>
                    @if( $newContent['position'] == 'top')
                        <p class="up rounded-md shadow-md">Haut de page</p>
                    @endif
                    @if( $newContent['position'] == 'center')
                        <p class="up rounded-md shadow-md">Centre de page (après grand titre)</p>
                    @endif
                    @if($newContent['position'] == 'bottom')
                        <p class="up rounded-md shadow-md">Bas de page (après grand titre ou avant footer)</p>
                    @endif
                    @if($newContent['position'] == 'bottom-2')
                        <p class="up rounded-md shadow-md">Bas bas de page (UNIQUEMENT PAGES ACCUEIL & GROUPE)</p>
                    @endif
                </div>

                <div class="col-sm-12">
                    <h3>Titre</h3>
                    <p class="up rounded-md shadow-md">{{ $newContent['titre_h2'] }}</p>
                </div>

                <div class="col-sm-12">
                    <h3>Contenu</h3>
                    <p style="color: red"><i>Attention contenu non-modifiable dans cette interface, toutes les
                            modifications
                            faites ici ne seront pas sauvegardées.</i></p>
                    <textarea class="up rounded-md shadow-md" id="preview"
                              style="height: 1000px; max-width: 1300px">{{ $newContent['content'] }}</textarea>
                </div>

            </div>

            <hr class="my-5">

            <div class="row g-3">
                <div class="col-sm-6">
                    <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/content/manage"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>
                <div class="col-sm-6">
                    <a class="btn comeback btn-success" role="button" type="button"
                       href="/bo-groupe-mo/content/edit/{{$newContent['id']}}" style="color: white">Modifier le nouvel
                        ajout</a>
                </div>

                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                    <div class="col-sm-12">
                        <form class="delete-content" action="/bo-groupe-mo/content/delete/{{$newContent['id']}}"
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
                       href="{{ route('contents-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif

    </section>

</x-app-layout>
