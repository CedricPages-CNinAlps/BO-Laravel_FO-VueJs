<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface de lecture d\' un contenu') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

        <div class="row g-3">
            <div class="col-sm-12">
                <a class="comeback btn btn-primary" role="button" type="button" href="{{route('contents-manage')}}"
                   style="margin-bottom: 40px">Retour à la synthèse</a>
            </div>
        </div>

        <h1 class="font-bold text-xl text-gray-800 leading-tight  mb-3">Contenu</h1>

        <h2 class="font-semibold text-l text-gray-800 leading-tight">
            Informations générales
        </h2>

        <div class="row g-3">
            <div class="col-sm-3">
                <h3>Page de rattachement</h3>
                @foreach($onglets as $onglet)
                    @if($showContent['header_onglets_id'] == $onglet['id'])
                        <p class="up rounded-md shadow-md">{{ $showContent['header_onglets_id'] }}
                            - {{$onglet['onglet']}}</p>
                    @endif
                @endforeach
            </div>

            <div class="col-sm-9">
                <h3>Zone de rattachement</h3>
                @if( $showContent['position'] == 'top')
                    <p class="up rounded-md shadow-md">Haut de page</p>
                @endif
                @if( $showContent['position'] == 'center')
                    <p class="up rounded-md shadow-md">Centre de page (après grand titre)</p>
                @endif
                @if($showContent['position'] == 'bottom')
                    <p class="up rounded-md shadow-md">Bas de page (après grand titre ou avant footer)</p>
                @endif
                @if($showContent['position'] == 'bottom-2')
                    <p class="up rounded-md shadow-md">Bas bas de page (UNIQUEMENT PAGES ACCUEIL & GROUPE)</p>
                @endif
            </div>

            <div class="col-sm-12">
                <h3>Titre</h3>
                <p class="up rounded-md shadow-md">{{ $showContent['titre_h2'] }}</p>
            </div>

            <div class="col-sm-12">
                <h3>Contenu</h3>
                <textarea class="up rounded-md shadow-md" id="preview"
                          style="height: 1000px; max-width: 1300px">{{ $showContent['content'] }}</textarea>
            </div>

        </div>

        <hr class="my-5">

        <div class="row g-3">
            <div class="col-sm-12">
                <a class="comeback btn btn-primary" role="button" type="button" href="{{route('contents-manage')}}"
                   style="margin-bottom: 40px">Retour à la synthèse</a>
            </div>
        </div>

    </section>
</x-app-layout>
