<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{--            {{ __('Editer les informations d\'un pilier') }}--}}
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
                            <p class="up rounded-md shadow-md">
                                    @if( $editJob['agency'] === 'Groupe_MO')
                                        Groupe MO
                                    @endif
                                    @if( $editJob['agency'] === 'Agence_CMO')
                                        Agence CMO
                                    @endif
                                    @if($editJob['agency'] === 'Agence_DMO')
                                        Agence DMO
                                    @endif
                                    @if($editJob['agency'] === 'Agence_EMO')
                                        Agence EMO
                                    @endif</p>
                        </div>

                        <div class="col-sm-2">
                            <h5>Localisation</h5>
                            <p class="up rounded-md shadow-md">{{$editJob['localisation']}}</p>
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
                            <textarea type="textarea" id="editor" class="form-control" name="abstract"
                                      placeholder="Résumé du poste"
                                      style="height: 400px; max-width: 1300px"
                                      value="{{$editJob['abstract']}}"
                            >{{$editJob['abstract']}}</textarea>
                        </div>

                        <div class="col-sm-12">
                            <h5>Description du poste</h5>
                            <textarea type="textarea" id="editor2" class="form-control" name="description"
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

            <script>
                $selecterChoosen = $(document).querySelector("#choosen").value
                //
                // $(document).ready(function () {
                //     hideAll();
                //     $("#choosen").change(function (e) {
                //         hideAll();
                //         $(e.target.options).removeClass();
                //         var $selectedOption = $(e.target.options[e.target.options.selectedIndex]);
                //         $selectedOption.addClass('selected');
                //         $('#' + $selectedOption.val()).show();
                //     });
                // });
                //
                // function hideAll() {
                //     $("#Groupe_MO").hide();
                //     $("#Agence_CMO").hide();
                //     $("#Agence_DMO").hide();
                //     $("#Agence_EMO").hide();
                // }
            </script>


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
