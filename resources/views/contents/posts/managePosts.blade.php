<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données d\'Actualité') }}
        </h2>
    </x-slot>

    <section class="container text-center">

        <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
            supprimer des informations.</p>

        <a class="btn btn-success add" role="button" type="button" href="{{ route('add-post') }}">Nouvel article</a>

        <div class="table-manage">

            {{ Form::open(['method' => 'get', 'id' => 'formSearch']) }}
            {{ Form::close() }}

            {{ Form::text('queryName', (isset($query) && isset($query['queryName']) ? $query['queryName'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Titre' ]) }}
            {{ Form::text('queryAbstract', (isset($query) && isset($query['queryAbstract']) ? $query['queryAbstract'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Résumé' ]) }}
            {{ Form::text('queryContent', (isset($query) && isset($query['queryContent']) ? $query['queryContent'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Contenu' ]) }}

            {{ Form::button('<span data-feather="search">@svg('images/pictos/search.svg', '')</span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']) }}

            <a href="{{ route('posts-manage') }}" class="btn btn-outline-secondary btn-sm">
                <span data-feather="x">@svg('images/pictos/cancel.svg', '')</span>
            </a>

            <h4 class="py-3">Nombre total d'articles : {{ $countPosts }}</h4>

            <table class="table  table-light table-striped table-hover table-sm  align-top">
                <tr class="align-middle table-secondary text-center">
                <th>ID</th>
                <th>EDIT</th>
                <th>DELETE</th>
                <th>Titre</th>
                <th>Url article</th>
                <th>Résumé</th>
                <th>Contenu</th>
{{--                <th>Lien image</th>--}}
                <th>ALT image</th>
                <th>Visuel</th>
                </tr>

                @foreach ($posts as $post)
                    <tr>
                    <td class="text-center" style="width: 60px">{{$post['id']}}</td>
                    <td style="width: 60px">
                        <a class="btn edit-header" role="button" type="button"
                           href="/bo-groupe-mo/posts/edit/{{$post['id']}}">
                            @svg('images/pictos/edit.svg', '')
                        </a>
                    </td>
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
                    <td>{{$post['name']}}</td>
                    <td>/{{$post['urlSEO']}}</td>
                    <td>
                        {{ str_limit(strip_tags($post['abstract']), 300) }}
                        @if (strlen(strip_tags($post['abstract'])) > 300)
                            <br><a href="/bo-groupe-mo/posts/edit/{{$post['id']}}" class="btn btn-link btn-sm">Voir plus</a>
                        @endif
                    </td>
                    <td>
                        {{ str_limit(strip_tags($post['content']), 300) }}
                        @if (strlen(strip_tags($post['content'])) > 300)
                            <br><a href="/bo-groupe-mo/posts/edit/{{$post['id']}}" class="btn btn-link btn-sm">Voir plus</a>
                        @endif
                    </td>
{{--                    <td>{{$post['img']}}</td>--}}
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
