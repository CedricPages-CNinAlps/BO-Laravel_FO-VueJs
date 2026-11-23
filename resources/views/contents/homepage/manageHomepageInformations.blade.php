<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface de gestion des données sur la page d\'accueil') }}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">
                @if(Auth::user()->role !== config('groupemo.roles.rh'))

        <h3>Interphase blocs catégories produits</h3>
        <p class="intro text-justify">Interface permettant la gestion des contenus des blocs catégories produits
            modifier le filtre ou éditer les informations.</p>

        <div class="table-manage">

            <table class="table  table-light table-striped table-hover table-bordered table-sm  align-middle">
                <tr class="align-middle table-secondary text-center">
                    {{--                        <th>ID</th>--}}
                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                        <th>EDITER</th>
                    @endif
                    <th>En ligne</th>
                    <th>Condition</th>
                    <th>Valeur du filtre</th>
                    <th>Produits MO-Shop</th>
                    <th>Description image</th>
                    <th>Visuel</th>

                </tr>

                @foreach ($limits as $limit)
                    @if($limit['name'] === 'categorie')
                        <tr class="align-middle">
                            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                <td style="width: 60px">
                                    <a class="btn edit-header" role="button" type="button"
                                       href="/bo-groupe-mo/home-page/edit/{{$limit['id']}}">
                                        @svg('images/pictos/edit.svg', '')
                                    </a>
                                </td>
                            @endif
                            <td>
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <form class="manage-category-visibility"
                                          action="/bo-groupe-mo/home-page/manage-update-visibility/{{$limit['id']}}"
                                          method="post"
                                          id="visibilityCheck"
                                    >
                                        {{ method_field('PUT') }}
                                        @csrf
                                        @if($limit['visibility'] === 'on')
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
                                    @if($limit['visibility'] === 'on')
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
                            <td>{{ 'Bloc '.$limit['name'] }}</td>
                            <td>
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <form class="manage-user"
                                          action="/bo-groupe-mo/home-page/manage-update/{{$limit['id']}}"
                                          method="post">
                                        {{ method_field('PUT') }}
                                        @csrf
                                        <div class="row" style="align-items: center">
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
                                                <button class="btn btn-lg" type="submit"
                                                        style="display: flex;flex-direction: column;align-items: center;">
                                                    @svg('images/pictos/editWith.svg', '')<i
                                                        style="font-size: x-small; color: darkgray">Validation</i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                @else
                                    {{$limit['category']}}
                                @endif
                            </td>
                                <td>
                                    @if($limit['linkshop'] !== null)
                                        <a href="{{$limit['linkshop']}}"
                                           target="_blank">Produits disponible</a>
                                    @else
                                        Pas de produits
                                    @endif
                                </td>
                            <td class="text-justify" style="padding-left: 10px;">{{$limit['alt']}}</td>
                            <td align="center"><img src="{{$limit['img']}}" width="60px"></td>
                        </tr>
                    @endif
                @endforeach
            </table>

            <hr class="my-5">

            <h3>Interphase de Sliders / Articles</h3>

            <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
                supprimer des informations.</p>

            <div class="table-manage">

                <table class="table table-light table-striped table-bordered table-hover table-sm  align-middle">
                    <tr class="align-middle table-secondary text-center">
                        <th>Section slider marques</th>
                        <th>Section slider produits</th>
                        <th>Section article</th>
                    </tr>
                    <tr class="align-middle">
                        <td>
                            <p>Slider marques, prise en compte des marques avec une position maximum :&nbsp</p>
                            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                <form class="manage-limit-brand" action="/bo-groupe-mo/home-page/brand-update/2"
                                      method="post">
                                    {{ method_field('PUT') }}
                                    @csrf
                                    <div class="row" style="align-items: center">
                                        <div class="col-sm-8">
                                            <select name="limitvalue" id="limitvalue" class="up rounded-md shadow-md"
                                                    style="width: 160px !important;">
                                                @foreach($limits as $limit)
                                                    @if($limit['name'] === 'brands')
                                                        <option value="{{$limit['limitvalue']}}">
                                                            @if($limit['limitvalue'] !== null)
                                                                Actuel {{$limit['limitvalue']}}
                                                            @else
                                                                Aucune données
                                                            @endif
                                                        </option>
                                                    @endif
                                                @endforeach
                                                <option value="">Aucune données</option>
                                                @foreach($allBrands as $maxPriority)
                                                    @if ($maxPriority['priority'] !== 1000)
                                                        <option
                                                            value="{{$maxPriority['priority']}}">{{$maxPriority['priority']}}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-sm-4">
                                            <button class="btn btn-lg" type="submit"
                                                    style="display: flex;flex-direction: column;align-items: center;">
                                                @svg('images/pictos/editWith.svg', '')<i
                                                    style="font-size: x-small; color: darkgray">Validation</i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            @else
                                @foreach($limits as $limit)
                                    @if($limit['name'] === 'brands')
                                        @if($limit['limitvalue'] !== null)
                                            {{$limit['limitvalue']}}
                                        @else
                                            Aucune données
                                        @endif
                                    @endif
                                @endforeach
                            @endif</td>
                        <td><p>Slider produits, prise en compte des produits avec une position maximum :&nbsp</p>
                            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                <form class="manage-limit-product" action="/bo-groupe-mo/home-page/product-update/1"
                                      method="post">
                                    {{ method_field('PUT') }}
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-sm-8">
                                            <select name="limitvalue" id="limitvalue" class="up rounded-md shadow-md"
                                                    style="width: 160px !important;">
                                                @foreach($limits as $limit)
                                                    @if($limit['name'] === 'products')
                                                        <option value="{{$limit['limitvalue']}}">
                                                            @if($limit['limitvalue'] !== null)
                                                                Actuel {{$limit['limitvalue']}}
                                                            @else
                                                                Aucune données
                                                            @endif
                                                        </option>
                                                    @endif
                                                @endforeach
                                                <option value="">Aucune données</option>
                                                @foreach($allProducts as $maxPriority)
                                                    @if ($maxPriority['priority'] !== 1000)
                                                        <option
                                                            value="{{$maxPriority['priority']}}">{{$maxPriority['priority']}}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-sm-4">
                                            <button class="btn btn-lg" type="submit"
                                                    style="display: flex;flex-direction: column;align-items: center;">
                                                @svg('images/pictos/editWith.svg', '')<i
                                                    style="font-size: x-small; color: darkgray">Validation</i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            @else
                                @foreach($limits as $limit)
                                    @if($limit['name'] === 'products')
                                        @if($limit['limitvalue'] !== null)
                                            {{$limit['limitvalue']}}
                                        @else
                                            Aucune données
                                        @endif
                                    @endif
                                @endforeach
                            @endif</td>
                        <td>
                            <p>Affichage des X derniers articles sur la page d'accueil :&nbsp</p>
                            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                <form class="manage-limit-post" action="/bo-groupe-mo/home-page/post-update/3"
                                      method="post">
                                    {{ method_field('PUT') }}
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-sm-8">
                                            <select name="limitvalue" id="limitvalue" class="up rounded-md shadow-md"
                                                    style="width: 120px !important;">
                                                @foreach($limits as $limit)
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
                                                @for($i = 1; $i <= sizeof($allPosts) ; $i++)
                                                    <option value="{{$i}}">{{$i}} article(s)</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div class="col-sm-4">
                                            <button class="btn btn-lg" type="submit"
                                                    style="display: flex;flex-direction: column;align-items: center;">
                                                @svg('images/pictos/editWith.svg', '')<i
                                                    style="font-size: x-small; color: darkgray">Validation</i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            @else
                                @foreach($limits as $limit)
                                    @if($limit['name'] === 'posts')
                                        @if($limit['limitvalue'] !== null)
                                            {{$limit['limitvalue']}} article(s)
                                        @else
                                            Aucun de visible
                                        @endif
                                    @endif
                                @endforeach
                            @endif</td>
                    </tr>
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

                            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette
                                page</h1>
                @endif
    </section>

</x-app-layout>
