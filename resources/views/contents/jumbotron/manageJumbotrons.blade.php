<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données des jumbotron') }}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
                supprimer des informations.</p>

            @if(Auth::user()->role !== config('groupemo.roles.reader'))
                <a class="btn btn-success add" role="button" type="button" href="{{ route('add-jumbotron') }}">Nouveau
                    jumbotron</a>
            @endif

            <div class="table-manage">

                {{ Form::open(['method' => 'get', 'id' => 'formSearch']) }}
                {{ Form::close() }}

                {{ Form::select('queryPage', $directoriesPages, (isset($query) && isset($query['queryPage']) ? $query['queryPage'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Page' ]) }}
                {{ Form::text('queryTitle', (isset($query) && isset($query['queryTitle']) ? $query['queryTitle'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Titre' ]) }}
                {{ Form::text('queryContent', (isset($query) && isset($query['queryContent']) ? $query['queryContent'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Contenu' ]) }}

                {{ Form::button('<span data-feather="search">@svg('images/pictos/search.svg', '')</span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']) }}

                <a href="{{ route('jumbotrons-manage') }}" class="btn btn-outline-secondary btn-sm">
                    <span data-feather="x">@svg('images/pictos/cancel.svg', '')</span>
                </a>

                <h4 class="py-3">Nombre total de Jumbotron : {{ $countJumbotrons }}</h4>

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
                        <th>Page</th>
                        <th>Titre</th>
{{--                        <th>Contenu</th>--}}
                        <th>Description image</th>
                        {{--                <th>Lien image</th>--}}
                        <th>Visuel</th>

                    </tr>

                    @foreach ($jumbotrons as $jumbotron)
                        <tr class="align-top">
                            <td class="text-center" style="width: 60px">{{$jumbotron['id']}}</td>
                            <td style="width: 60px">
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <a class="btn edit-header" role="button" type="button"
                                       href="/bo-groupe-mo/jumbotron/edit/{{$jumbotron['id']}}">
                                        @svg('images/pictos/edit.svg', '')
                                    </a>
                                @else
                                    <a class="btn show-archive" role="button" type="button"
                                       href="/bo-groupe-mo/jumbotron/show/{{$jumbotron['id']}}">
                                        @svg('images/pictos/eye.svg', '')
                                    </a>
                                @endif
                            </td>
                            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                <td style="width: 60px">
                                    <form class="delete-jumbotron"
                                          action="/bo-groupe-mo/jumbotron/delete/{{$jumbotron['id']}}"
                                          method="post">
                                        @method('DELETE')
                                        @csrf
                                        <button class="btn btn-lg" type="submit">
                                            @svg('images/pictos/delete.svg', '')
                                        </button>
                                    </form>
                                </td>
                            @endif
                            @foreach($onglets as $onglet)
                                @if($jumbotron['header_onglets_id'] == $onglet['id'])
                                    <td>{{$onglet['onglet']}}</td>
                                @endif
                            @endforeach
                            <td class="intro text-left">{{ strip_tags($jumbotron['title']) }}</td>
{{--                            <td width="400px" class="intro text-left">--}}
{{--                                {{ Str::limit(strip_tags($jumbotron['content']), 150) }}--}}
{{--                                @if (strlen(strip_tags($jumbotron['content'])) > 150)--}}
{{--                                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))--}}

{{--                                        <br><a href="/bo-groupe-mo/jumbotron/edit/{{$jumbotron['id']}}"--}}
{{--                                               class="btn btn-link btn-sm">Voir plus</a>--}}
{{--                                    @else--}}
{{--                                        <br><a href="/bo-groupe-mo/jumbotron/show/{{$jumbotron['id']}}"--}}
{{--                                               class="btn btn-link btn-sm">Voir plus</a>--}}
{{--                                    @endif--}}
{{--                                @endif--}}
{{--                            </td>--}}
                            <td>{{$jumbotron['alt']}}</td>
                            {{--                    <td>{{$jumbotron['img']}}</td>--}}
                            <td><img src="{{$jumbotron['img']}}" width="100px"></td>
                        </tr>
                    @endforeach

                </table>

                @if(!empty($query))
                    {!!$jumbotrons->appends($query)->links()!!}
                @else
                    {!! $jumbotrons->links() !!}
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

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>

</x-app-layout>
