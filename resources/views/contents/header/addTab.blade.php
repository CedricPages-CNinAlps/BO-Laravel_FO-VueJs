<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un nouvel onglet au Header') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary ml-3" role="button" type="button" href="/bo-groupe-mo/header/manage"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouvel onglet</h1>

            <form class="newTab" method="POST" action="{{ route('added-tab') }}">
                @csrf
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Informations générales
                    </h2>
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <x-label for="onglet" class="form-label">Nom de l'onglet</x-label>
                            <x-input type="text" class="form-control" name="onglet" placeholder="Nom de l'onglet"
                                     required/>
                        </div>

                        <div class="col-sm-4">
                            <x-label for="route" class="form-label">Structure de l'url <i>(Hors nom de domaine)</i>
                            </x-label>
                            <x-input type="text" class="form-control" name="route" placeholder="Structure de l'url"
                                     required/>
                        </div>

                        <div class="col-sm-4">
                            <x-label for="icon" class="form-label">Nom icon MDI</x-label>
                            <x-input type="text" class="form-control" name="icon" value="mdi-" required/>
                            <p><i>Lien pour chercher le nom (mdi-...) : <br><a
                                        href="https://vuetifyjs.com/en/features/icon-fonts/#material-design-icons" target="_blank">https://vuetifyjs.com/en/features/icon-fonts/#material-design-icons</a></i>
                            </p>
                        </div>

                    </div>

                    <hr class="my-5">
                    <p class="validation"><strong>Pour confirmer le nouvel onglet, cliquez sur "Ajouter".</strong></p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Ajouter') }}
                    </x-button>
                    {{--                <a class="add btn btn-success" type="submit">Ajouter</a>--}}
                </div>
            </form>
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
