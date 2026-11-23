<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Confirmation de modification d\' un contenu') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <div class="row g-3">
                <div class="col-sm-6">
                    <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/content/manage"
                       style="margin-bottom: 40px">Retour à la synthèse</a>
                </div>
                <div class="col-sm-6">
                    <a class="btn comeback btn-success" role="button" type="button"
                       href="/bo-groupe-mo/content/edit/{{$updateContent['id']}}">Modifier l'édition</a>
                </div>
            </div>

            <h1 class="font-bold text-xl text-gray-800 leading-tight  mb-3">Contenu mis à jour</h1>

            <h2 class="font-semibold text-l text-gray-800 leading-tight">
                Informations générales
            </h2>

            <div class="row g-3">
                <div class="col-sm-3">
                    <h3>Page de rattachement</h3>
                    @foreach($onglets as $onglet)
                        @if($updateContent['header_onglets_id'] == $onglet['id'])
                            <p class="up rounded-md shadow-md">{{ $updateContent['header_onglets_id'] }}
                                - {{$onglet['onglet']}}</p>
                        @endif
                    @endforeach
                </div>

                <div class="col-sm-9">
                    <h3>Zone de rattachement</h3>
                    @if( $updateContent['position'] == 'top')
                        <p class="up rounded-md shadow-md">Haut de page</p>
                    @endif
                    @if( $updateContent['position'] == 'center')
                        <p class="up rounded-md shadow-md">Centre de page (après grand titre)</p>
                    @endif
                    @if($updateContent['position'] == 'bottom')
                        <p class="up rounded-md shadow-md">Bas de page (après grand titre ou avant footer)</p>
                    @endif
                    @if($updateContent['position'] == 'bottom-2')
                        <p class="up rounded-md shadow-md">Bas bas de page (UNIQUEMENT PAGES ACCUEIL & GROUPE)</p>
                    @endif
                </div>

                <div class="col-sm-12">
                    <h3>Titre</h3>
                    <p class="up rounded-md shadow-md">{{ $updateContent['titre_h2'] }}</p>
                </div>

                <div class="col-sm-12">
                    <h3>Contenu</h3>
                    <textarea class="up rounded-md shadow-md" id="preview"
                              style="height: 1000px; max-width: 1300px">{{ $updateContent['content'] }}</textarea>
                </div>

            </div>

            <hr class="my-5">
            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                <div class="container text-center">
                    <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
                    <form class="delete-content" action="/bo-groupe-mo/content/delete/{{$updateContent['id']}}"
                          method="post">
                        @method('DELETE')
                        @csrf
                        <x-button class="ml-3 btn btn-danger" type="submit"
                                  style="color: white">{{ __('Supprimer') }}</x-button>
                    </form>
                </div>
            @endif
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
