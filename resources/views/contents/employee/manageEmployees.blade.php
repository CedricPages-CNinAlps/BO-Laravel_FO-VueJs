<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données des collaborateurs') }}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">

        <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
            supprimer des informations.</p>

        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
            <a class="btn btn-success add" role="button" type="button" href="{{ route('add-employee') }}">Nouveau
                collaborateur</a>
        @endif
        <a class="btn btn-primary add" role="button" type="button" href="{{ route('teams-manage') }}">Retour aux
            équipes</a>

        <div class="table-manage">

            {{ Form::open(['method' => 'get', 'id' => 'formSearch']) }}
            {{ Form::close() }}

            {{ Form::select('queryVisibility', $optionVisibility, (isset($query['queryVisibility']) ? $query['queryVisibility'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Visibilité sur le site ___' ]) }}
            {{ Form::text('queryName', (isset($query) && isset($query['queryName']) ? $query['queryName'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Prénom ou Nom employé' ]) }}
            {{ Form::text('queryFunction', (isset($query) && isset($query['queryFunction']) ? $query['queryFunction'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Fonction' ]) }}

            {{ Form::button('<span data-feather="search">@svg('images/pictos/search.svg', '')</span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']) }}

            <a href="{{ route('employees-manage') }}" class="btn btn-outline-secondary btn-sm">
                <span data-feather="x">@svg('images/pictos/cancel.svg', '')</span>
            </a>

            <h4 class="py-3">
                Nombre d'employés : {{ $countEmployees }}
            </h4>

            <table class="table  table-light table-striped table-bordered table-hover table-sm  align-middle">
                <tr class="align-middle table-secondary text-center">
                    <th>ID</th>
                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                        <th>EDITER</th>
                    @endif
                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                        <th>SUPPRIMER</th>
                    @endif
                    <th>En ligne</th>
                    <th>Equipe</th>
                    <th>Prénom</th>
                    <th>Nom</th>
                    <th>Fonction</th>
                    <th>Lien portrait</th>
                    <th>Description portrait</th>
                    <th>Visuel</th>

                </tr>

                @foreach ($employees as $employee)
                    <tr>
                        <td class="text-center" style="width: 60px">{{$employee['id']}}</td>
                        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                            <td style="width: 60px">
                                <a class="btn edit-header" role="button" type="button"
                                   href="/bo-groupe-mo/employee/edit/{{$employee['id']}}">
                                    @svg('images/pictos/edit.svg', '')
                                </a>
                        </td>
                        @endif
                        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                            <td style="width: 60px">
                                <form class="delete-employee" action="/bo-groupe-mo/employee/delete/{{$employee['id']}}"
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
                                <form class="manage-employee"
                                      action="/bo-groupe-mo/employee/manage-update/{{$employee['id']}}"
                                      method="post"
                                      id="visibilityCheck"
                                >
                                    {{ method_field('PUT') }}
                                    @csrf
                                    @if($employee['visibility'] === 'on')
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
                                @if($employee['visibility'] === 'on')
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
                        <td>
                            @foreach($teams as $team)
                                @if($employee['teams_id'] === $team['id'])
                                    {{$team['name']}}
                                @endif
                            @endforeach</td>
                        <td>{{$employee['first_name']}}</td>
                        <td>{{$employee['last_name']}}</td>
                        <td>{{$employee['function']}}</td>
                        <td>{{$employee['alt']}}</td>
                        <td>{{$employee['img']}}</td>
                        <td><img src="{{$employee['img']}}" width="100px"></td>
                    </tr>
                @endforeach

            </table>

            @if(!empty($query))
                {!!$employees->appends($query)->links()!!}
            @else
                {!! $employees->links() !!}
            @endif
        </div>

    </section>

</x-app-layout>
