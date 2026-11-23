<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un nouveau contenu') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))
            <a class="comeback btn btn-primary ml-3" role="button" type="button" href="{{ route('contents-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouveau contenu</h1>

            <form class="newcontent" method="POST" action="{{ route('added-content', [$contentAdd]) }}">
                @method('POST')
                @csrf
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Informations générales
                    </h2>
                    <div class="row g-3">

                        <div class="col-sm-6">
                            <x-label for="header_onglets_id" class="form-label">Page de rattachement</x-label>
                            <select name="header_onglets_id" id="header_onglets_id" class="up rounded-md shadow-md"
                                    required>
                                <option value="">Choisir la page de rattachement .....</option>
                                @foreach($onglets as $onglet)
                                    <option value="{{$onglet['id']}}">{{$onglet['id']}} - {{$onglet['onglet']}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="position" class="form-label">Zone de rattachement dans la page</x-label>
                            <select name="position" id="position" class="up rounded-md shadow-md" required>
                                <option value="">Choisir la zone de rattachement .....</option>
                                <option value="top">Haut de page</option>
                                <option value="center">Centre de page (après grand titre)</option>
                                <option value="bottom">Bas de page (après grand titre ou avant footer)</option>
                                <option value="bottom-2">Bas bas de page (UNIQUEMENT PAGES ACCUEIL & GROUPE)</option>
                            </select>
                        </div>

                        <div class="col-sm-12">
                            <x-label for="titre_h2" class="form-label">Titre H3 <i style="font-size: xx-small">(Facultatif)</i>
                            </x-label>
                            <x-input type="text" class="form-control" name="titre_h2" placeholder="Titre H3"></x-input>
                        </div>

                        <div class="col-sm-12">
                            <x-label for="content" class="form-label">Contenu</x-label>
                            <p style="color: red"><i>Attention pour l'ajout de medias vidéo, seul le lien fourni dans
                                    l'onglet "Vidéos" est utilisable, import extérieur bloqué</i></p>
                            <textarea type="textarea" id="editor" class="form-control" name="content"
                                      placeholder="Contenu"
                                      style="height: 1000px; max-width: 1300px"
{{--                                      data-id="{{ $contentAdd->id }}"--}}
{{--                                      data-type="{{ get_class($contentAdd) }}"--}}
{{--                                      data-url="{{ route('attachments.store') }}"--}}
                            ></textarea>
                        </div>

                    </div>

                    <hr class="my-5">

                    <p class="validation"><strong>Pour confirmer le nouveau contenu, cliquez sur "Ajouter".</strong></p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Ajouter') }}
                    </x-button>
                </div>
            </form>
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
