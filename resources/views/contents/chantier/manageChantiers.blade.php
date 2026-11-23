<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données des chantiers') }}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">
        @if (Auth::user()->role !== config('groupemo.roles.rh'))

        <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
            supprimer des informations.</p>

        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
            <a class="btn btn-success add" role="button" type="button" href="{{ route('add-chantier') }}">Nouveau
                chantier</a>
        @endif

        <div class="table-manage">

            {{ Form::open(['method' => 'get', 'id' => 'formSearch']) }}
            {{ Form::close() }}


            {{ Form::select('queryAgence', $directoriesAgences, (isset($query) && isset($query['queryAgence']) ? $query['queryAgence'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Agence' ]) }}
            {{ Form::text('queryLocalisation', (isset($query) && isset($query['queryLocalisation']) ? $query['queryLocalisation'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Ville du chantier' ]) }}

            {{ Form::button('<span data-feather="search">@svg('images/pictos/search.svg', '')</span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']) }}

            <a href="{{ route('chantiers-manage') }}" class="btn btn-outline-secondary btn-sm">
                <span data-feather="x">@svg('images/pictos/cancel.svg', '')</span>
            </a>

            <h4 class="py-3">Nombre total de chantiers : {{ $countConstructions }}</h4>

            <table class="table  table-light table-striped table-bordered table-hover table-sm  align-middle">
                <tr class="align-middle table-secondary text-center">
                    <th>ID</th>
                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                        <th>EDITER</th>
                    @endif
                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                        <th>SUPPRIMER</th>
                    @endif
                    <th>Agence distributrice</th>
                    <th>Ville chantier</th>
                    <th>Latitude</th>
                    <th>Longitude</th>

                </tr>

                @foreach ($chantiers as $chantier)
                    <tr>
                        <td class="text-center" style="width: 60px">{{$chantier['id']}}</td>
                        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                            <td style="width: 60px">
                                <a class="btn edit-header" role="button" type="button"
                                   href="/bo-groupe-mo/chantier/edit/{{$chantier['id']}}">
                                    @svg('images/pictos/edit.svg', '')
                                </a>
                        </td>
                        @endif
                        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                            <td style="width: 60px">
                                <form class="delete-chantier" action="/bo-groupe-mo/chantier/delete/{{$chantier['id']}}"
                                      method="post">
                                    @method('DELETE')
                                    @csrf
                                    <button class="btn btn-lg" type="submit">
                                        @svg('images/pictos/delete.svg', '')
                                    </button>
                                </form>
                            </td>
                        @endif
                        <td>{{$chantier['agence']}}</td>
                        <td>{{$chantier['localisation']}}</td>
                        <td>{{$chantier['latitude']}}</td>
                        <td>{{$chantier['longitude']}}</td>
                    </tr>
                @endforeach

            </table>

            @if(!empty($query))
                {!!$chantiers->appends($query)->links()!!}
            @else
                {!! $chantiers->links() !!}
            @endif

        </div>
        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('dashboard') }}"
                       style="margin-bottom: 40px; color: white">Retour au dashboard</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette
                page</h1>
        @endif
    </section>

</x-app-layout>
