<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations de l\'onglet') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/header/manage"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Onglet {{$editTab['onglet']}} édition</h1>

            <form class="manage-activity" action="/bo-groupe-mo/header/update/{{$editTab['id']}}" method="post">
                {{ method_field('PUT') }}
                @csrf

                <div>

                    <h2 class="font-semibold text-l text-gray-800 leading-tight">
                        Informations générales
                    </h2>

                    <div class="row g-3">
                        <div class="col-sm-4">
                            <h5>Nom de l'onglet</h5>
                            <x-input type="text" class="form-control" name="onglet" placeholder="Nom de l'onglet"
                                     value="{{$editTab['onglet']}}" required></x-input>
                        </div>

                        <div class="col-sm-4">
                            <h5>Structure de l'url <i>(Hors nom de domaine)</i></h5>
                            <x-input type="text" class="form-control" name="route" placeholder="Structure de l'url"
                                     value="{{$editTab['route']}}" required></x-input>
                        </div>

                        <div class="col-sm-4">
                            <h5>Nom icon MDI</h5>
                            <x-input type="text" class="form-control" name="icon" placeholder="mdi-name"
                                     value="{{$editTab['icon']}}" required></x-input>
                            <p><i>Lien pour chercher le nom (mdi-...) : <br><a
                                        href="https://vuetifyjs.com/en/features/icon-fonts/#material-design-icons" target="_blank">https://vuetifyjs.com/en/features/icon-fonts/#material-design-icons</a></i>
                            </p>
                        </div>

                    </div>

                    <hr class="my-4">

                    <p class="validation"><strong>Après tous changements</strong> dans les champs
                        d'informations,<strong>cliquez
                            sur
                            "Mettre à jour"</strong>.</p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Mettre à jour') }}
                    </x-button>
                </div>
            </form>
            <div class="container text-center">
                <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
                <form class="delete-onglet" action="/bo-groupe-mo/header/delete/{{$editTab['id']}}"
                      method="post">
                    @method('DELETE')
                    @csrf
                    <x-button class="ml-3 btn btn-danger" type="submit"
                              style="color: white">{{ __('Supprimer') }}</x-button>
                </form>
            </div>
        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('dashboard') }}"
                       style="margin-bottom: 40px; color: white">Retour au dashboard</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>
</x-app-layout>
