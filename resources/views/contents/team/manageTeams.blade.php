<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données des équipes') }}
        </h2>
    </x-slot>

    <section class="text-center" style="padding-right: 100px; padding-left: 100px">

        <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
            supprimer des informations.</p>

        @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_COMMERCE'))
            <a class="btn btn-success add" role="button" type="button" href="{{ route('add-team') }}">Nouvelle
                équipe</a>
        @endif

        <div class="table-manage">

            {{ Form::open(['method' => 'get', 'id' => 'formSearch']) }}
            {{ Form::close() }}

            {{ Form::text('queryName', (isset($query) && isset($query['queryName']) ? $query['queryName'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Nom équipe' ]) }}

            {{ Form::button('<span data-feather="search">@svg('images/pictos/search.svg', '')</span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']) }}

            <a href="{{ route('teams-manage') }}" class="btn btn-outline-secondary btn-sm">
                <span data-feather="x">@svg('images/pictos/cancel.svg', '')</span>
            </a>

            <h4 class="py-3">
                <div class="row g-3">
                    <div class="col-sm-6">
                        Nombre d'équipes : {{ $countTeams }}
                    </div>

                    <div class="col-sm-6">
                        Nombre d'employés : {{ $countEmployees }} <br>
                    </div>
                </div>
            </h4>

            <table class="table  table-light table-striped table-bordered table-hover table-sm  align-middle">
                <tr class="align-middle table-secondary text-center">
                    <th>ID</th>
                    @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_COMMERCE'))
                        <th>EDITER</th>
                    @endif
                    @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_EDITOR') && Auth::user()->role !== env('USER_COMMERCE'))
                        <th>SUPPRIMER</th>
                    @endif
                    <th>NOM</th>
                    <th>Description image</th>
                    <th>Visuel</th>
                    <th>Collaborateur(s)
                        @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_COMMERCE'))
                            <a class="btn btn-success add" role="button" type="button"
                               href="{{ route('add-employee') }}">+</a>
                        @endif
                        <a class="btn btn-primary add" role="button" type="button"
                           href="{{ route('employees-manage') }}">Voir plus</a>
                    </th>
                </tr>

                @foreach ($teams as $team)
                    <tr class="align-top">
                        <td class="text-center" style="width: 60px">{{$team['id']}}</td>
                        @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_COMMERCE'))
                            <td style="width: 60px">
                                <a class="btn edit-header" role="button" type="button"
                                   href="/bo-groupe-mo/team/edit/{{$team['id']}}">
                                    @svg('images/pictos/edit.svg', '')
                                </a>
                        </td>
                        @endif
                        @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_EDITOR') && Auth::user()->role !== env('USER_COMMERCE'))
                            <td style="width: 60px">
                                <form class="delete-team" action="/bo-groupe-mo/team/delete/{{$team['id']}}"
                                      method="post">
                                    @method('DELETE')
                                    @csrf
                                    <button class="btn btn-lg" type="submit">
                                        @svg('images/pictos/delete.svg', '')
                                    </button>
                                </form>
                            </td>
                        @endif
                        <td>{{$team['name']}}</td>
                        <td>{{$team['alt']}}</td>
                        <td><img src="{{$team['img']}}" width="100px"/></td>
                        <td>
                            <table class="table  table-hover table-sm align-middle">
                                @foreach($employees as $employee)
                                    @if($team['id'] == $employee['teams_id'])
                                        <tr>
                                            @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_COMMERCE'))
                                                <td style="width: 60px">
                                                    <a class="btn edit-logo" role="button" type="button"
                                                       href="/bo-groupe-mo/employee/edit/{{$employee['id']}}">
                                                        @svg('images/pictos/edit.svg', '')
                                                    </a>
                                                </td>
                                            @endif
                                            @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_EDITOR') && Auth::user()->role !== env('USER_COMMERCE'))
                                                <td style="width: 60px">
                                                    <form class="delete-logo"
                                                          action="/bo-groupe-mo/employee/delete/{{$employee['id']}}"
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
                                                <ul>
                                                    <ol>
                                                        <li><img src="{{$employee['img']}}" width="30px"
                                                                 class="mx-auto d-block"></li>
                                                        <li>{{ $employee['first_name'] }} {{$employee['last_name']}}</li>
                                                        <hr class="my-1">
                                                        <li>Fonction : {{ $employee['function'] }}</li>
                                                        <li>Alt img : {{ $employee['alt'] }}</li>
                                                    </ol>
                                                </ul>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </table>
                        </td>
                    </tr>
                @endforeach

            </table>

            @if(!empty($query))
                {!!$teams->appends($query)->links()!!}
            @else
                {!! $teams->links() !!}
            @endif
        </div>

    </section>

</x-app-layout>
