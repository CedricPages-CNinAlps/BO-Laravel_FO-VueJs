<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données des emplois à pourvoir') }}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">

        <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
            supprimer des informations.</p>

        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
            <a class="btn btn-success add" role="button" type="button" href="{{ route('add-job') }}">Nouvelle offre
                d'emploi</a>
        @endif

        <div class="table-manage">

            {{ Form::open(['method' => 'get', 'id' => 'formSearch']) }}
            {{ Form::close() }}

            {{ Form::select('queryVisibility', $optionVisibility, (isset($query['queryVisibility']) ? $query['queryVisibility'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Visibilité sur le site ___' ]) }}
            {{ Form::text('queryName', (isset($query) && isset($query['queryName']) ? $query['queryName'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Nom' ]) }}
            {{ Form::text('queryAbstract', (isset($query) && isset($query['queryAbstract']) ? $query['queryAbstract'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Extrait' ]) }}
            {{ Form::text('queryDescription', (isset($query) && isset($query['queryDescription']) ? $query['queryDescription'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Contenu' ]) }}
            {{ Form::text('queryAgency', (isset($query) && isset($query['queryAgency']) ? $query['queryAgency'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Agence' ]) }}

            {{ Form::button('<span data-feather="search">@svg('images/pictos/search.svg', '')</span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']) }}

            <a href="{{ route('jobs-manage') }}" class="btn btn-outline-secondary btn-sm">
                <span data-feather="x">@svg('images/pictos/cancel.svg', '')</span>
            </a>

            <h4 class="py-3">Nombre total d'offres d'emploi : {{ $countJobsOffer }}</h4>

            <table class="table  table-light table-striped table-bordered table-hover table-sm  align-middle">
                <tr class="align-middle table-secondary text-center">
                    <th>ID</th>
                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                        <th>EDITER</th>
                    @else
                        <th>VOIR</th>
                    @endif
                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                        <th>SUPPRIMER</th>
                    @endif
                    <th>En ligne</th>
                    <th>Référence</th>
                    <th>Titre emploi</th>
                    <th>Résumé</th>
                    <th>Description</th>
                    <th>Agence</th>
                    <th>Lieu</th>
                    <th>Type de contrat</th>
                    <th>Type de poste</th>
                    <th>Salaire</th>
                    <th>Volume horaire</th>
                    <th>Qualification</th>
                    <th>Avantage</th>
                </tr>

                @foreach ($jobsOffer as $job)
                    <tr class="align-top">
                        <td class="text-center" style="width: 60px">{{$job['id']}}</td>
                        <td style="width: 60px">
                            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                <a class="btn edit-header" role="button" type="button"
                                   href="/bo-groupe-mo/job-offer/edit/{{$job['id']}}">
                                    @svg('images/pictos/edit.svg', '')
                                </a>
                            @else
                                <a class="btn show-archive" role="button" type="button"
                                   href="/bo-groupe-mo/job-offer/show/{{$job['id']}}">
                                    @svg('images/pictos/eye.svg', '')
                                </a>
                            @endif
                        </td>
                        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                            <td style="width: 60px">
                                <form class="delete-pillar" action="/bo-groupe-mo/job-offer/delete/{{$job['id']}}"
                                      method="post">
                                    @method('DELETE')
                                    @csrf
                                    <button class="btn btn-lg" type="submit">
                                        @svg('images/pictos/delete.svg', '')
                                    </button>
                                </form>
                            </td>
                        @endif
                        <td>
                            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                <form class="manage-pillar"
                                      action="/bo-groupe-mo/job-offer/manage-update/{{$job['id']}}"
                                      method="post"
                                      id="visibilityCheck"
                                >
                                    {{ method_field('PUT') }}
                                    @csrf
                                    @if($job['visibility'] === 'on')
                                        <input type="hidden" name="visibility" value="null">
                                        <button class="btn btn-lg" type="submit">
                                            @svg('images/pictos/editWith.svg', '')
                                        </button>
                                    @else
                                        <input type="hidden" name="visibility" value="on">
                                        <button class="btn btn-lg" type="submit">
                                            @svg('images/pictos/unpublied.svg', '')
                                        </button>
                                    @endif
                                </form>
                            @else
                                @if($job['visibility'] === 'on')
                                    <p>
                                        @svg('images/pictos/editWith.svg', '')
                                    </p>
                                @else
                                    <p>
                                        @svg('images/pictos/unpublied.svg', '')
                                    </p>
                                @endif
                            @endif
                        </td>
                        <td>{{$job['refoffer']}}</td>
                        <td>{{$job['title']}}</td>
                        <td>
                            {{ Str::limit(strip_tags($job['abstract']), 150) }}
                            @if (strlen(strip_tags($job['abstract'])) > 150)
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <br><a href="/bo-groupe-mo/job-offer/edit/{{$job['id']}}"
                                           class="btn btn-link btn-sm">Voir plus</a>
                                @else
                                    <br><a href="/bo-groupe-mo/job-offer/show/{{$job['id']}}"
                                           class="btn btn-link btn-sm">Voir plus</a>
                                @endif
                            @endif
                        </td>
                        <td>
                            {{ Str::limit(strip_tags($job['description']), 150) }}
                            @if (strlen(strip_tags($job['description'])) > 150)
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <br><a href="/bo-groupe-mo/job-offer/edit/{{$job['id']}}"
                                           class="btn btn-link btn-sm">Voir plus</a>
                                @else
                                    <br><a href="/bo-groupe-mo/job-offer/show/{{$job['id']}}"
                                           class="btn btn-link btn-sm">Voir plus</a>
                                @endif
                            @endif
                        </td>
                        <td> {{$job['agency']}}
{{--                            @if( $job['agency'] === 'Groupe MO')--}}
{{--                                Groupe MO--}}
{{--                            @endif--}}
{{--                            @if( $job['agency'] === 'Agence CMO')--}}
{{--                                Agence CMO--}}
{{--                            @endif--}}
{{--                            @if($job['agency'] === 'Agence DMO')--}}
{{--                                Agence DMO--}}
{{--                            @endif--}}

                        </td>
                        <td>{{$job['localisation']}}</td>
                        <td>{{$job['contract']}}</td>
                        <td>{{$job['jobtype']}}</td>
                        <td>{{$job['salary']}}</td>
                        <td>{{$job['workperiods']}}</td>
                        <td>{{$job['qualifications']}}</td>
                        <td>{{$job['advantage']}}</td>
                    </tr>
                @endforeach

            </table>

            @if(!empty($query))
                {!!$jobsOffer->appends($query)->links()!!}
            @else
                {!! $jobsOffer->links() !!}
            @endif

        </div>

    </section>

</x-app-layout>
