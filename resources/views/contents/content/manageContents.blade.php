<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données des contenus') }}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
                supprimer des informations.</p>

            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                <a class="btn btn-success add" role="button" type="button" href="{{ route('add-content') }}">Nouveau
                    contenu</a>
            @endif

            <div class="table-manage">

                {{ Form::open(['method' => 'get', 'id' => 'formSearch']) }}
                {{ Form::close() }}

                {{ Form::select('queryVisibility', $optionVisibility, (isset($query['queryVisibility']) ? $query['queryVisibility'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Visibilité sur le site ___' ]) }}
                {{ Form::select('queryPage', $directoriesPages, (isset($query) && isset($query['queryPage']) ? $query['queryPage'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Page' ]) }}
                {{ Form::select('queryPosition', $directoriesPosition, (isset($query) && isset($query['queryPosition']) ? $query['queryPosition'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Position ___' ]) }}
                {{ Form::text('queryTitle', (isset($query) && isset($query['queryTitle']) ? $query['queryTitle'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Titre' ]) }}
                {{ Form::text('queryContent', (isset($query) && isset($query['queryContent']) ? $query['queryContent'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Contenu' ]) }}

                {{ Form::button('<span data-feather="search">@svg('images/pictos/search.svg', '')</span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']) }}

                <a href="{{ route('contents-manage') }}" class="btn btn-outline-secondary btn-sm">
                    <span data-feather="x">@svg('images/pictos/cancel.svg', '')</span>
                </a>

                <h4 class="py-3">Nombre total de contenus de page : {{ $countContents }}</h4>

                <table class="table table-light table-striped table-bordered table-hover table-sm align-middle">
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
                        <th>Page</th>
                        <th>Position</th>
                        <th>Titre H2</th>
                        <th>Contenu</th>
                    </tr>

                    @foreach ($contents as $content)
                        <tr class="align-top">
                            <td class="text-center" style="width: 60px">{{$content['id']}}</td>
                            <td style="width: 60px">
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <a class="btn edit-header" role="button" type="button"
                                       href="/bo-groupe-mo/content/edit/{{$content['id']}}">
                                        @svg('images/pictos/edit.svg', '')
                                    </a>
                                @else
                                    <a class="btn show-archive" role="button" type="button"
                                       href="/bo-groupe-mo/content/show/{{$content['id']}}">
                                        @svg('images/pictos/eye.svg', '')
                                    </a>
                                @endif
                            </td>
                            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                <td style="width: 60px">
                                    <form class="delete-content"
                                          action="/bo-groupe-mo/content/delete/{{$content['id']}}"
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
                                    <form class="manage-content"
                                          action="/bo-groupe-mo/content/manage-update/{{$content['id']}}"
                                          method="post"
                                          id="visibilityCheck"
                                    >
                                        {{ method_field('PUT') }}
                                        @csrf
                                        @if($content['visibility'] === 'on')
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
                                    @if($content['visibility'] === 'on')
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
                            @foreach($onglets as $onglet)
                                @if($content['header_onglets_id'] == $onglet['id'])
                                    <td>{{$onglet['onglet']}}</td>
                                @endif
                            @endforeach
                            <td>@if( $content['position'] == 'top')
                                    Haut de page
                                @endif
                                @if( $content['position'] == 'center')
                                    Centre de page (après grand titre)
                                @endif
                                @if($content['position'] == 'bottom')
                                    Bas de page (après grand titre ou avant footer)
                                @endif
                                @if($content['position'] == 'bottom-2')
                                    Bas bas de page (UNIQUEMENT PAGES ACCUEIL & GROUPE)
                                @endif
                            </td>
                            <td>{{$content['titre_h2']}}</td>
                            <td width="400px" class="intro text-left">
                                {{ Str::limit(strip_tags($content['content']), 150) }}
                                @if (strlen(strip_tags($content['content'])) > 150)
                                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                        <br><a href="/bo-groupe-mo/content/edit/{{$content['id']}}"
                                               class="btn btn-link btn-sm">Voir
                                            plus</a>
                                    @else
                                        <br><a href="/bo-groupe-mo/content/show/{{$content['id']}}"
                                               class="btn btn-link btn-sm">Voir plus</a>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach

                </table>

                @if(!empty($query))
                    {!!$contents->appends($query)->links()!!}
                @else
                    {!! $contents->links() !!}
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
