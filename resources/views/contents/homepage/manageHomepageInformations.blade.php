<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface de gestion des données sur la page d\'accueil') }}
        </h2>
    </x-slot>

    <section class="container text-center">
        @if(Auth::user()->role !== env('USER_COMMERCE'))

            <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
                supprimer des informations.</p>

            <div class="table-manage">

                <table class="table  table-light table-striped table-hover table-sm  align-middle">
                    <tr class="align-middle table-secondary text-center">
                        {{--                        <th>ID</th>--}}
                        @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_COMMERCE'))
                            <th>EDITER</th>
                        @else
                            <th>VOIR</th>
                        @endif
                        {{--                        @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_EDITOR') && Auth::user()->role !== env('USER_COMMERCE'))--}}
                        {{--                            <th>SUPPRIMER</th>--}}
                        {{--                        @endif--}}
                        <th>Condition</th>
                        <th>Valeur</th>
                        <th>Description image</th>
                        <th>Visuel</th>

                    </tr>

                    @foreach ($limits as $limit)
                        @if($limit['name'] === 'categorie')
                            <tr class="align-top">
                                {{--                            <td class="text-center" style="width: 60px">{{$limit['id']}}</td>--}}
                                <td style="width: 60px">
                                    @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_COMMERCE'))
                                        <a class="btn edit-header" role="button" type="button"
                                           href="/bo-groupe-mo/home-page/edit/{{$limit['id']}}">
                                            @svg('images/pictos/edit.svg', '')
                                        </a>
                                    @else
                                        <a class="btn show-archive" role="button" type="button"
                                           href="/bo-groupe-mo/home-page/show/{{$limit['id']}}">
                                            @svg('images/pictos/eye.svg', '')
                                        </a>
                                    @endif
                                </td>
                                {{--                            @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_EDITOR') && Auth::user()->role !== env('USER_COMMERCE'))--}}
                                {{--                                <td style="width: 60px">--}}
                                {{--                                    <form class="delete-home-page"--}}
                                {{--                                          action="/bo-groupe-mo/home-page/delete/{{$limit['id']}}"--}}
                                {{--                                          method="post">--}}
                                {{--                                        @method('DELETE')--}}
                                {{--                                        @csrf--}}
                                {{--                                        <button class="btn btn-lg" type="submit">--}}
                                {{--                                            @svg('images/pictos/delete.svg', '')--}}
                                {{--                                        </button>--}}
                                {{--                                    </form>--}}
                                {{--                                </td>--}}
                                {{--                            @endif--}}
                                {{--                            @foreach($onglets as $onglet)--}}
                                {{--                                @if($limit['header_onglets_id'] == $onglet['id'])--}}
                                {{--                                    <td>{{$onglet['onglet']}}</td>--}}
                                {{--                                @endif--}}
                                {{--                            @endforeach--}}
                                <td>{{$limit['name']}}</td>
                                <td>
                                    {{--                                {{ $limit['category'] }}--}}
                                    <form class="manage-user"
                                          action="/bo-groupe-mo/home-page/manage-update/{{$limit['id']}}"
                                          method="post">
                                        {{ method_field('PUT') }}
                                        @csrf
                                        <div class="row g-3">
                                            <div class="col-sm-8">
                                                <select name="category" id="category" class="up rounded-md shadow-md"
                                                        style="width: 230px !important; height: 42px !important;">
                                                    <option value="{{$limit['category']}}">
                                                        Act : {{$limit['category']}}
                                                    </option>
                                                    @foreach($categories as $category)
                                                        <option value="{{$category}}"
                                                                style="width: 230px !important;">
                                                            {{$category}}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-sm-4">
                                                <button class="btn btn-lg" type="submit">
                                                    @svg('images/pictos/editWith.svg', '')
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </td>
                                <td>{{$limit['alt']}}</td>
                                <td><img src="{{$limit['img']}}" width="100px"></td>
                            </tr>
                        @endif
                    @endforeach

                </table>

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
