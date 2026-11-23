<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un contenu') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/content/manage"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Contenu édition</h1>

            <form class="manage-content" action="/bo-groupe-mo/content/update/{{$editContent['id']}}" method="post">
                {{ method_field('PUT') }}
                @csrf
                <h2 class="font-semibold text-l text-gray-800 leading-tight">
                    Informations générales
                </h2>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <h5>Pages de rattachement</h5>
                        <select name="header_onglets_id" id="header_onglets_id" class="up rounded-md shadow-md col-sm-6"
                                required>
                            <option
                                value="{{$editContent['header_onglets_id']}}">
                                @foreach($onglets as $onglet)
                                    Actuelle : page ID {{$editContent['header_onglets_id']}}
{{--                                    - {{$editContent['id']}}/{{$onglet['onglet']}}--}}
                            </option>
                            <option value="{{$onglet['id']}}">{{$onglet['id']}} - {{$onglet['onglet']}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-6">
                        <h5>Zone de rattachement dans la page</h5>
                        <select name="position" id="position" class="up rounded-md shadow-md" required>
                            <option value="{{$editContent['position']}}">Position actuelle :
                                @if( $editContent['position'] == 'top')
                                    Haut de page
                                @endif
                                @if( $editContent['position'] == 'center')
                                    Centre de page (après grand titre)
                                @endif
                                @if($editContent['position'] == 'bottom')
                                    Bas de page (après grand titre ou avant footer)
                                @endif
                                @if($editContent['position'] == 'bottom-2')
                                    Bas bas de page (UNIQUEMENT PAGES ACCUEIL & GROUPE)
                                @endif</option>
                            <option value="top">Haut de page</option>
                            <option value="center">Centre de page (après grand titre)</option>
                            <option value="bottom">Bas de page (après grand titre ou avant footer)</option>
                            <option value="bottom-2">Bas bas de page (UNIQUEMENT PAGES ACCUEIL & GROUPE)</option>
                        </select>
                    </div>


                    <div class="col-sm-12">
                        <h5>Titre H3 <i style="font-size: xx-small">(Facultatif)</i></h5>
                        <x-input type="text" class="form-control" name="titre_h2" placeholder="Titre"
                                 value="{{$editContent['titre_h2']}}"></x-input>
                    </div>

                    <div class="col-sm-12">
                        <h5>Contenu</h5>
                        <p style="color: red"><i>Attention pour l'ajout de medias vidéo, seul le lien fourni dans
                                l'onglet "Vidéos" est utilisable, import extérieur bloqué</i></p>
                        <textarea type="textarea" id="editor" class="form-control" name="content" placeholder="Contenu"
{{--                                  data-id="{{ $editContent->id }}"--}}
{{--                                  data-type="{{ get_class($editContent) }}"--}}
{{--                                  data-url="{{ route('attachments.store') }}"--}}
                                  value="{{$editContent['content']}}" style="height: 1000px; max-width: 1300px">
                        {{$editContent['content']}}</textarea>
                    </div>

                </div>

                <hr class="my-5">

                <p class="validation"><strong>Après tous changements</strong> dans les champs d'informations,<strong>cliquez
                        sur
                        "Mettre à jour"</strong>.</p>
                <x-button class="ml-3 btn-success" style="color: white">
                    {{ __('Mettre à jour') }}
                </x-button>
            </form>
            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                <div class="container text-center">
                    <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
                    <form class="delete-content" action="/bo-groupe-mo/content/delete/{{$editContent['id']}}"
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
