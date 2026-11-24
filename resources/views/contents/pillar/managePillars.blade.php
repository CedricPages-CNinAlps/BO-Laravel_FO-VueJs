<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données des activités') }}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">

        <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
            supprimer des informations.</p>

        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))
        <a class="btn btn-success add" role="button" type="button" href="{{ route('add-pillar') }}">Nouveau pilier</a>
        @endif

        <div class="table-manage">

            {{ Form::open(['method' => 'get', 'id' => 'formSearch']) }}
            {{ Form::close() }}

            {{ Form::select('queryVisibility', $optionVisibility, (isset($query['queryVisibility']) ? $query['queryVisibility'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Visibilité sur le site ___' ]) }}
            {{ Form::text('queryName', (isset($query) && isset($query['queryName']) ? $query['queryName'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Nom' ]) }}
            {{ Form::text('queryDescription', (isset($query) && isset($query['queryDescription']) ? $query['queryDescription'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Contenu' ]) }}

            {{ Form::button('<span data-feather="search">@svg('images/pictos/search.svg', '')</span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']) }}

            <a href="{{ route('pillars-manage') }}" class="btn btn-outline-secondary btn-sm">
                <span data-feather="x">@svg('images/pictos/cancel.svg', '')</span>
            </a>

            <h4 class="py-3">Nombre total de piliers : {{ $countPillars }}</h4>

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
                    <th>NOM</th>
                    <th>Description</th>
                    <th>Description image</th>
                    <th>Visuel</th>
                </tr>

                @foreach ($pillars as $pillar)
                    <tr class="align-top">
                        <td class="text-center" style="width: 60px">{{$pillar['id']}}</td>
                        <td style="width: 60px">
                            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                <a class="btn edit-header" role="button" type="button"
                                   href="/bo-groupe-mo/pillar/edit/{{$pillar['id']}}">
                                    @svg('images/pictos/edit.svg', '')
                                </a>
                            @else
                                <a class="btn show-archive" role="button" type="button"
                                   href="/bo-groupe-mo/pillar/show/{{$pillar['id']}}">
                                    @svg('images/pictos/eye.svg', '')
                                </a>
                            @endif
                        </td>
                        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                            <td style="width: 60px">
                                <form class="delete-pillar" action="/bo-groupe-mo/pillar/delete/{{$pillar['id']}}"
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
                                      action="/bo-groupe-mo/pillar/manage-update/{{$pillar['id']}}"
                                      method="post"
                                      id="visibilityCheck"
                                >
                                    {{ method_field('PUT') }}
                                    @csrf
                                    @if($pillar['visibility'] === 'on')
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
                                @if($pillar['visibility'] === 'on')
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
                        <td>{{$pillar['name']}}</td>
                        <td>
                            {{ Str::limit(strip_tags($pillar['description']), 150) }}
                            @if (strlen(strip_tags($pillar['description'])) > 150)
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <br><a href="/bo-groupe-mo/pillar/edit/{{$pillar['id']}}"
                                           class="btn btn-link btn-sm">Voir plus</a>
                                @else
                                    <br><a href="/bo-groupe-mo/pillar/show/{{$pillar['id']}}"
                                           class="btn btn-link btn-sm">Voir plus</a>
                                @endif
                            @endif
                        </td>
                        <td>{{$pillar['alt']}}</td>
                        <td><img src="{{$pillar['img']}}" width="100px"></td>
                    </tr>
                @endforeach

            </table>

            @if(!empty($query))
                {!!$pillars->appends($query)->links()!!}
            @else
                {!! $pillars->links() !!}
            @endif

        </div>

    </section>

</x-app-layout>
