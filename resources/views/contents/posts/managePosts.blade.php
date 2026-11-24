<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données d\'Actualité') }}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">

        <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
            supprimer des informations.</p>

        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))
            <a class="btn btn-success add" role="button" type="button" href="{{ route('add-post') }}">Nouvel article</a>
        @endif

        <div class="table-manage">

            {{ Form::open(['method' => 'get', 'id' => 'formSearch']) }}
            {{ Form::close() }}

            {{ Form::select('queryVisibility', $optionVisibility, (isset($query['queryVisibility']) ? $query['queryVisibility'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Visibilité sur le site ___' ]) }}
            {{ Form::text('queryName', (isset($query) && isset($query['queryName']) ? $query['queryName'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Titre' ]) }}
            {{ Form::text('queryAbstract', (isset($query) && isset($query['queryAbstract']) ? $query['queryAbstract'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Résumé' ]) }}
            {{ Form::text('queryContent', (isset($query) && isset($query['queryContent']) ? $query['queryContent'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Contenu' ]) }}

            {{ Form::button('<span data-feather="search">@svg('images/pictos/search.svg', '')</span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']) }}

            <a href="{{ route('posts-manage') }}" class="btn btn-outline-secondary btn-sm">
                <span data-feather="x">@svg('images/pictos/cancel.svg', '')</span>
            </a>

            <h4 class="py-3">Nombre total d'articles : {{ $countPosts }}</h4>

            <div class="py-3" style="display: flex; flex-direction: row;justify-content: center;align-items: center">
                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                <p style="margin-top: 18px">Affichage des X derniers articles sur la page d'accueil :&nbsp</p>
                <form class="manage-limit-post" action="/bo-groupe-mo/posts/post-update/3"
                      method="post">
                    {{ method_field('PUT') }}
                    @csrf
                    <div class="row" style="align-items: center">
                        <div class="col-sm-8">
                            <select name="limitvalue" id="limitvalue" class="up rounded-md shadow-md"
                                    style="width: 180px !important;">
                                @foreach($limitPosts as $limit)
                                    @if($limit['name'] === 'posts')
                                        <option value="{{$limit['limitvalue']}}">
                                            @if($limit['limitvalue'] !== null)
                                                {{$limit['limitvalue']}} article(s)
                                            @else
                                                Aucun de visible
                                            @endif
                                        </option>
                                        <hr>
                                    @endif
                                @endforeach
                                <option value="">Aucun de visible</option>
                                @for($i = 1; $i <= sizeof($posts) ; $i++)
                                    <option value="{{$i}}">{{$i}} article(s)</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <button class="btn btn-lg" type="submit" style="display: flex;flex-direction: column;align-items: center;">
                                @svg('images/pictos/editWith.svg', '')<i
                                    style="font-size: x-small; color: darkgray">Validation</i>
                            </button>
                        </div>
                    </div>
                </form>
                @else
                    @foreach($limitPosts as $limit)
                        @if($limit['name'] === 'posts')
                            @switch($limit['limitvalue'])
                                @case(null)
                                <p>La section "actualité" ne s'affiche plus sur la page d'accueil.</p>
                                @break
                                @case($limit['limitvalue'] > 1)
                                <p>Section actualité : affichage des {{$limit['limitvalue']}} derniers articles sur la page d'accueil, du plus récent au plus ancien.</p>
                                @break
                                @case(1)
                                <p>Section actualité : affichage du dernier article publié sur la page d'accueil.</p>
                                @break
                            @endswitch
                        @endif
                    @endforeach
                @endif
            </div>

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
                    <th>Titre</th>
                    <th>Url article</th>
                    <th>Résumé</th>
                    <th>Contenu</th>
                    <th>ALT image</th>
                    <th>Visuel</th>
                </tr>

                @foreach ($posts as $post)
                    <tr>
                        <td class="text-center" style="width: 60px">{{$post['id']}}</td>
                        <td style="width: 60px">
                            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                <a class="btn edit-header" role="button" type="button"
                                   href="/bo-groupe-mo/posts/edit/{{$post['id']}}">
                                    @svg('images/pictos/edit.svg', '')
                                </a>
                            @else
                                <a class="btn show-archive" role="button" type="button"
                                   href="/bo-groupe-mo/posts/show/{{$post['id']}}">
                                    @svg('images/pictos/eye.svg', '')
                                </a>
                            @endif
                        </td>
                        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                            <td style="width: 60px">
                                <form class="delete-post" action="/bo-groupe-mo/posts/delete/{{$post['id']}}"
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
                                <form class="manage-post"
                                      action="/bo-groupe-mo/posts/manage-update/{{$post['id']}}"
                                      method="post"
                                      id="visibilityCheck"
                                >
                                    {{ method_field('PUT') }}
                                    @csrf
                                    @if($post['visibility'] === 'on')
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
                                @if($post['visibility'] === 'on')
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
                        <td class="intro text-left">{{$post['name']}}</td>
                        <td><a href="{{config('app.url')}}/actualites/{{$post->urlSEO}}"
                               target="_blank">/{{$post['urlSEO']}}</a></td>
                        <td class="intro text-left">
                            {{ Str::limit(strip_tags($post['abstract']), 150) }}
                            @if (strlen(strip_tags($post['abstract'])) > 150)
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <br><a href="/bo-groupe-mo/posts/edit/{{$post['id']}}" class="btn btn-link btn-sm">Voir
                                        plus</a>
                                @else
                                    <br><a href="/bo-groupe-mo/posts/show/{{$post['id']}}"
                                           class="btn btn-link btn-sm">Voir plus</a>
                                @endif
                            @endif
                        </td>
                        <td class="intro text-left">
                            {{ Str::limit(strip_tags($post['content']), 150) }}
                            @if (strlen(strip_tags($post['content'])) > 150)
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <br><a href="/bo-groupe-mo/posts/edit/{{$post['id']}}" class="btn btn-link btn-sm">Voir
                                        plus</a>
                                @else
                                    <br><a href="/bo-groupe-mo/posts/show/{{$post['id']}}"
                                           class="btn btn-link btn-sm">Voir plus</a>
                                @endif
                            @endif
                        </td>
                        <td>{{$post['alt']}}</td>
                        <td><img src="{{$post['img']}}" width="100px"></td>
                    </tr>
                @endforeach

            </table>

            @if(!empty($query))
                {!!$posts->appends($query)->links()!!}
            @else
                {!! $posts->links() !!}
            @endif

        </div>

    </section>

</x-app-layout>
