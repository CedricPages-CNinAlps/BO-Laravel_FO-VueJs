<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter une nouvelle offre d\'emploi') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

        <a class="comeback btn btn-primary ml-3" role="button" type="button" href="{{ route('jobs-manage') }}"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_COMMERCE'))
            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouvelle offre d'emploi</h1>

            <form class="newJob" method="POST" action="{{ route('added-job') }}">
                @csrf
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Informations générales
                    </h2>
                    <div class="row g-3">
                        <div class="col-sm-12">
                            <x-label for="title" class="form-label">Titre du poste</x-label>
                            <x-input type="text" class="form-control" name="title" placeholder="Titre du poste" required></x-input>
                        </div>

                        <div class="col-sm-2">
                            <x-label for="agency" class="form-label">Agence</x-label>
                            <select name="agency" id="choosen" class="up rounded-md shadow-md" style="width: 260px">
                                <option value="" class="selected">Choisir l'agence</option>
                                <option value="Groupe MO">Groupe MO</option>
                                <option value="Agence CMO">Agence CMO</option>
                                <option value="Agence DMO">Agence DMO</option>
                                <option value="Agence EMO">Agence EMO</option>
                            </select>
                        </div>

                        <div class="col-sm-2">
                            <x-label for="localisation" class="form-label">Localisation</x-label>
                            <select name="localisation" id="Groupe MO" class="up rounded-md shadow-md" style="width: 260px">
                                <option value="" class="local">Choisir la localisation</option>
                                <option id="Agence CMO" value="Saint-Egrève (38)">Saint-Egrève (38)</option>
                                <option id="Agence DMO" value="Chambéry (73)">Chambéry (73)</option>
                                <option id="Agence EMO" value="Sainte-Blandine (38)">Sainte-Blandine (38)</option>
                            </select>
{{--                            <x-input type="text" class="form-control" name="localisation" placeholder="Saint-Egrève (38)"--}}
{{--                                     id="Agence_CMO" value="Saint-Egrève (38)"></x-input>--}}
{{--                            <x-input type="text" class="form-control" name="localisation" placeholder="Chambéry (73)"--}}
{{--                                     id="Agence_DMO" value="Chambéry (73)"></x-input>--}}
{{--                            <x-input type="text" class="form-control" name="localisation" placeholder="Sainte-Blandine (38)"--}}
{{--                                     id="Agence_EMO" value="Sainte-Blandine (38)"></x-input>--}}
                        </div>

                        <div class="col-sm-2">
                            <x-label for="salary" class="form-label">Salaire</x-label>
                            <x-input type="text" class="form-control" name="salary" placeholder="Salaire"></x-input>
                        </div>

                        <div class="col-sm-2">
                            <x-label for="contract" class="form-label">Type de contrat <i style="font-size: xx-small">(Facultatif)</i></x-label>
                            <x-input type="text" class="form-control" name="contract" placeholder="Type de contrat"></x-input>
                        </div>

                        <div class="col-sm-2">
                            <x-label for="jobtype" class="form-label">Type de poste <i style="font-size: xx-small">(Facultatif)</i></x-label>
                            <x-input type="text" class="form-control" name="jobtype" placeholder="Type de poste"></x-input>
                        </div>

                        <div class="col-sm-2">
                            <x-label for="workperiods" class="form-label">Volume horaire <i style="font-size: xx-small">(Facultatif)</i></x-label>
                            <x-input type="text" class="form-control" name="workperiods" placeholder="Volume horaire"></x-input>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="qualifications" class="form-label">Qualifications <i style="font-size: xx-small">(Facultatif)</i></x-label>
                            <x-input type="text" class="form-control" name="qualifications" placeholder="Qualifications"></x-input>
                        </div>

                        <div class="col-sm-6">
                            <x-label for="advantage" class="form-label">Avantages <i style="font-size: xx-small">(Facultatif)</i></x-label>
                            <x-input type="text" class="form-control" name="advantage" placeholder="Avantages"></x-input>
                        </div>

                        <div class="col-sm-12">
                            <x-label for="abstract" class="form-label">Résumé du poste</x-label>
                            <p style="margin-bottom: unset !important;"><i style="font-size: small;color: red; font-weight: bold">Limité à 400 caractères soit ~65 mots</i></p>
                            <textarea type="textarea" id="editorFooter" class="form-control" name="abstract"
                                      placeholder="Résumé du poste" maxlength="400"
                                      style="height: 400px; max-width: 1300px"
                        ></textarea>
                        </div>

                        <div class="col-sm-12">
                            <x-label for="description" class="form-label">Description du poste</x-label>
                            <textarea type="textarea" id="editorFooter" class="form-control" name="description"
                                      placeholder="Description du poste"
                                      style="height: 800px; max-width: 1300px"
                        ></textarea>
                        </div>

                    </div>

                    <hr class="my-5">

                    <p class="validation"><strong>Pour confirmer la nouvelle offre d'emploi, cliquez sur "Ajouter".</strong></p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Ajouter') }}
                    </x-button>

                </div>
            </form>

{{--            <script>--}}
{{--                $(document).ready(function () {--}}
{{--                    hideAll();--}}
{{--                    $("#choosen").change(function (e) {--}}
{{--                        hideAll();--}}
{{--                        $(e.target.options).removeClass();--}}
{{--                        var $selectedOption = $(e.target.options[e.target.options.selectedIndex]);--}}
{{--                        $selectedOption.addClass('selected');--}}
{{--                        $('#' + $selectedOption.val()).show();--}}
{{--                    });--}}
{{--                });--}}

{{--                function hideAll() {--}}
{{--                    $("#Groupe_MO").hide();--}}
{{--                    $("#Agence_CMO").hide();--}}
{{--                    $("#Agence_DMO").hide();--}}
{{--                    $("#Agence_EMO").hide();--}}
{{--                }--}}
{{--            </script>--}}

        @else
            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif

    </section>

</x-app-layout>
