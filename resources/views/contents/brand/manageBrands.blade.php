<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données marques') }}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">

        <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
            supprimer des informations.</p>

        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))
            <a class="btn btn-success add" role="button" type="button" href="{{ route('add-brand') }}">Nouvelle
                marque</a>
        @endif

        <div class="table-manage">

            {{ Form::open(['method' => 'get', 'id' => 'formSearch']) }}
            {{ Form::close() }}

            {{ Form::select('queryVisibility', $optionVisibility, (isset($query['queryVisibility']) ? $query['queryVisibility'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Visibilité sur le site ___' ]) }}
            {{ Form::text('queryName', (isset($query) && isset($query['queryName']) ? $query['queryName'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Marque' ]) }}
            {{ Form::text('queryDesciption', (isset($query) && isset($query['queryDesciption']) ? $query['queryDesciption'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Descriptions marque' ]) }}
            {{ Form::text('queryCategorie', (isset($query) && isset($query['queryCategorie']) ? $query['queryCategorie'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Catégorie' ]) }}
            {{ Form::text('queryMetiers', (isset($query) && isset($query['queryMetiers']) ? $query['queryMetiers'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Métiers' ]) }}

            {{ Form::button('<span data-feather="search">@svg('images/pictos/search.svg', '')</span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']) }}

            <a href="{{ route('brands-manage') }}" class="btn btn-outline-secondary btn-sm">
                <span data-feather="x">@svg('images/pictos/cancel.svg', '')</span>
            </a>

            @if($countBrands !== $countBrandsVisible)
                <h4 class="py-3">Nombre total de marques : {{ $countBrands }}, dont {{ $countBrandsVisible }} en ligne
                    sur le site.</h4>
            @else
                <h4 class="py-3">Nombre total de marques : {{ $countBrands }}</h4>
            @endif

            <div class="py-3" style="display: flex; flex-direction: row;justify-content: center;align-items: center">
                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                    <p style="margin-top: 18px">Slider marques, prise en compte des marques avec une position maximum
                        :&nbsp</p>
                    <form class="manage-limit-brand" action="/bo-groupe-mo/brand/brand-update/2"
                          method="post">
                        {{ method_field('PUT') }}
                        @csrf
                        <div class="row" style="align-items: center">
                            <div class="col-sm-8">
                                <select name="limitvalue" id="limitvalue" class="up rounded-md shadow-md"
                                        style="width: 180px !important;">
                                    @foreach($limitBrand as $limit)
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
                    @foreach($limitBrand as $limit)
                        @if($limit['name'] === 'brands')
                            @switch($limit['limitvalue'])
                                @case(null)
                                    <p>Section slider marques : prend en compte toutes les marques avec des positions
                                        aléatoires.</p>
                                    @break
                                @case($limit['limitvalue'] > 1)
                                    <p>Section slider marques : prend en compte les {{$limit['limitvalue']}} premières
                                        positions par ordre de priorité.</p>
                                    @break
                                @case(1)
                                    <p>Section slider marques : prend en compte la marque en position 1.</p>
                                    @break
                            @endswitch
                        @endif
                    @endforeach
                @endif
            </div>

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
                    <th>Position</th>
                    <th>Marque</th>
                    <th>Url marque</th>
                    <th>Url MO-Shop</th>
                    <th>Description</th>
                    <th>Image principale</th>
                    <th>Description image principale</th>
                    <th>Catégorie</th>
                    <th>Métiers</th>
                </tr>

                @foreach ($brands as $brand)
                    <tr class="align-top">
                        <td class="text-center" style="width: 60px">{{$brand['id']}}</td>
                        <td style="width: 60px">
                            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                <a class="btn edit-header" role="button" type="button"
                                   href="/bo-groupe-mo/brand/edit/{{$brand['id']}}">
                                    @svg('images/pictos/edit.svg', '')
                                </a>
                            @else
                                <a class="btn show-archive" role="button" type="button"
                                   href="/bo-groupe-mo/brand/show/{{$brand['id']}}">
                                    @svg('images/pictos/eye.svg', '')
                                </a>
                            @endif
                        </td>
                        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                            <td style="width: 60px">
                                <form class="delete-brand" action="/bo-groupe-mo/brand/delete/{{$brand['id']}}"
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
                                <form class="manage-brand"
                                      action="/bo-groupe-mo/brand/manage-update/{{$brand['id']}}"
                                      method="post"
                                      id="visibilityCheck"
                                >
                                    {{ method_field('PUT') }}
                                    @csrf
                                    @if($brand['visibility'] === 'on')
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
                                @if($brand['visibility'] === 'on')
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
                            @if($brand['priority'] === 1000)
                                Non
                            @else
                                Place<br><strong>{{$brand['priority']}}</strong>
                            @endif
                        </td>
                        <td>{{$brand['name']}}</td>
                        <td>
                            <a href="/nos-marques/{{$brand['urlBrand']}}"
                               target="_blank">/{{$brand['urlBrand']}}</a>
                        </td>
                        <td>
                            @if($brand['linkshop'] !== null)
                            <a href="{{$brand['linkshop']}}"
                               target="_blank">Produits MO-Shop {{$brand['name']}}</a>
                            @else
                                Pas de produits MO-Shop
                            @endif
                        </td>
                        <td class="intro text-left" style="width: 400px !important;">
                            {{ Str::limit(strip_tags($brand['description']), 150) }}
                            @if (strlen(strip_tags($brand['description'])) > 150)
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <br><a href="/bo-groupe-mo/brand/edit/{{$brand['id']}}"
                                           class="btn btn-link btn-sm">Voir
                                        plus</a>
                                @else
                                    <br><a href="/bo-groupe-mo/brand/show/{{$brand['id']}}"
                                           class="btn btn-link btn-sm">Voir plus</a>
                                @endif
                            @endif
                        </td>
                        <td align="center">{{$brand['src']}}
                            <img src="{{$brand['src']}}" width="100px">
                        </td>
                        <td>{{$brand['alt']}}</td>
                        <td>{{$brand['category']}}</td>
                        <td>{{$brand['trade']}}</td>
                    </tr>
                @endforeach

            </table>

            @if(!empty($query))
                {!!$brands->appends($query)->links()!!}
            @else
                {!! $brands->links() !!}
            @endif

        </div>

    </section>

</x-app-layout>
