<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'une offre d\'emploi') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">

        <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('jobs-manage') }}"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_COMMERCE'))

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Edition poste
                référence {{$editJob['refoffer']}}
            </h1>

            <form class="manage-jobs" action="/bo-groupe-mo/job-offer/update/{{$editJob['id']}}" method="post">
                {{ method_field('PUT') }}
                @csrf

                <div>

                    <h2 class="font-semibold text-l text-gray-800 leading-tight">
                        Informations générales
                    </h2>

                    <div class="row g-3">
                        <div class="col-sm-12">
                            <h5>Titre du poste</h5>
                            <x-input value="{{$editJob['title']}}" type="text" class="form-control" name="title"
                                     placeholder="Titre du poste" required></x-input>
                        </div>

                        <div class="col-sm-2">
                            <h5>Agence</h5>
                            <select style="width: 260px" name="agency" id="agency" class="up rounded-md shadow-md"
                                    required>
                                <option value="{{$editJob['agency']}}">Actuelle :
                                    {{$editJob['agency']}}
                                    {{--                                    @if( $editJob['agency'] === 'Groupe MO')--}}
                                    {{--                                        Groupe MO--}}
                                    {{--                                    @endif--}}
                                    {{--                                    @if( $editJob['agency'] === 'Agence CMO')--}}
                                    {{--                                        Agence CMO--}}
                                    {{--                                    @endif--}}
                                    {{--                                    @if($editJob['agency'] === 'Agence DMO')--}}
                                    {{--                                        Agence DMO--}}
                                    {{--                                    @endif--}}
                                    {{--                                    @if($editJob['agency'] === 'Agence EMO')--}}
                                    {{--                                        Agence EMO--}}
                                    {{--                                    @endif--}}
                                </option>
                                <option value="Groupe MO">Groupe MO</option>
                                <option value="Agence CMO">Agence CMO</option>
                                <option value="Agence DMO">Agence DMO</option>
                                <option value="Agence EMO-2">Agence EMO</option>
                            </select>
                        </div>

                        <div class="col-sm-2">
                            <h5>Localisation</h5>
                            {{--                            <x-input type="text" class="form-control" name="localisation"--}}
                            {{--                                     value="{{$editJob['localisation']}}"></x-input>--}}
                            <select style="width: 260px" name="localisation" id="localisation"
                                    class="up rounded-md shadow-md" required>
                                <option value="{{$editJob['localisation']}}">Actuelle :
                                    @if( $editJob['localisation'] === 'Saint-Egrève (38)')
                                        Saint-Egrève (38)
                                    @endif
                                    @if( $editJob['localisation'] === 'Chambéry (73)')
                                        Chambéry (73)
                                    @endif
                                    @if($editJob['localisation'] === 'Sainte-Blandine (38)')
                                        Sainte-Blandine (38)
                                    @endif
                                </option>
                                <option value="Saint-Egrève (38)">Saint-Egrève (38)</option>
                                <option value="Chambéry (73)">Chambéry (73)</option>
                                <option value="Sainte-Blandine (38)">Sainte-Blandine (38)</option>
                            </select>
                        </div>

                        <div class="col-sm-2">
                            <h5>Salaire</h5>
                            <x-input value="{{$editJob['salary']}}" type="text" class="form-control" name="salary"
                                     placeholder="Salaire"></x-input>
                        </div>

                        <div class="col-sm-2">
                            <h5>Type de contrat <i style="font-size: xx-small">(Facultatif)</i></h5>
                            <x-input value="{{$editJob['contract']}}" type="text" class="form-control" name="contract"
                                     placeholder="Type de contrat"></x-input>
                        </div>

                        <div class="col-sm-2">
                            <h5>Type de poste <i style="font-size: xx-small">(Facultatif)</i></h5>
                            <x-input value="{{$editJob['jobtype']}}" type="text" class="form-control" name="jobtype"
                                     placeholder="Type de poste"></x-input>
                        </div>

                        <div class="col-sm-2">
                            <h5>Volume horaire <i style="font-size: xx-small">(Facultatif)</i></h5>
                            <x-input value="{{$editJob['workperiods']}}" type="text" class="form-control"
                                     name="workperiods" placeholder="Volume horaire"></x-input>
                        </div>

                        <div class="col-sm-6">
                            <h5>Qualifications <i style="font-size: xx-small">(Facultatif)</i></h5>
                            <x-input value="{{$editJob['qualifications']}}" type="text" class="form-control"
                                     name="qualifications" placeholder="Qualifications"></x-input>
                        </div>

                        <div class="col-sm-6">
                            <h5>Avantages <i style="font-size: xx-small">(Facultatif)</i></h5>
                            <x-input value="{{$editJob['advantage']}}" type="text" class="form-control" name="advantage"
                                     placeholder="Avantages"></x-input>
                        </div>

                        <div class="col-sm-12">
                            <h5>Résumé du poste</h5>
                            <p style="margin-bottom: unset !important;"><i style="font-size: small;color: red; font-weight: bold">Limité à 400 caractères soit ~65 mots</i></p>
                            <textarea type="textarea" id="editorFooter" class="form-control" name="abstract"
                                      placeholder="Résumé du poste" maxlength="400"
                                      style="height: 400px; max-width: 1300px"
                                      value="{{$editJob['abstract']}}"
                            >{{$editJob['abstract']}}</textarea>
                        </div>

                        <div class="col-sm-12">
                            <h5>Description du poste</h5>
                            <textarea type="textarea" id="editorFooter" class="form-control" name="description"
                                      placeholder="Description du poste"
                                      style="height: 800px; max-width: 1300px"
                                      value="{{$editJob['description']}}"
                            >{{$editJob['description']}}</textarea>
                        </div>
                    </div>

                    <hr class="my-5">

                    <p class="validation"><strong>Après tous changements</strong> dans les champs
                        d'informations,<strong>cliquez
                            sur
                            "Mettre à jour"</strong>.</p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Mettre à jour') }}
                    </x-button>
                </div>
            </form>

            @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_EDITOR') && Auth::user()->role !== env('USER_COMMERCE'))
                <div class="container text-center">
                    <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
                    <form class="delete-Activity" action="/bo-groupe-mo/job-offer/delete/{{$editJob['id']}}"
                          method="post">
                        @method('DELETE')
                        @csrf
                        <x-button class="ml-3 btn btn-danger" type="submit"
                                  style="color: white">{{ __('Supprimer') }}</x-button>
                    </form>
                </div>
            @endif

        @else
            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>
</x-app-layout>
