<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données du footer') }}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
                supprimer des informations.</p>

            <a class="btn btn-success add" role="button" type="button" href="/bo-groupe-mo/footer/add">Nouveau bloc
                footer</a>

            <div class="table-manage">
                <table class="table  table-light table-striped table-bordered table-hover table-sm  align-middle">
                    <tr class="align-middle table-secondary text-center">
                        <th>ID</th>
                        <th>EDIT</th>
                        <th>DELETE</th>
                        <th>NOM DE L'item</th>
                        <th>Contenu</th>
                        {{--                    <th>Autre contenu</th>--}}
                        <th>Logo(s) <a class="btn btn-primary add" role="button" type="button"
                                       href="/bo-groupe-mo/footer-logo/add">+</a></th>
                        <th>Réseau(x) <a class="btn btn-primary add" role="button" type="button"
                                         href="/bo-groupe-mo/footer-network/add">+</a></th>
                    </tr>

                    @foreach ($footerItems as $item)
                        <tr class="align-top">
                            <td class="text-center" style="width: 60px">{{$item['id']}}</td>
                            <td style="width: 60px">
                                <a class="btn edit-footer" role="button" type="button"
                                   href="/bo-groupe-mo/footer/edit/{{$item['id']}}">
                                    @svg('images/pictos/edit.svg', '')
                                </a>
                            </td>
                            <td style="width: 60px">
                                <form class="delete-footer" action="/bo-groupe-mo/footer/delete/{{$item['id']}}"
                                      method="post">
                                    @method('DELETE')
                                    @csrf
                                    <button class="btn btn-lg" type="submit">
                                        @svg('images/pictos/delete.svg', '')
                                    </button>
                                </form>
                            </td>
                            <td>{{$item['item']}}</td>
                            <td>
                                {{ Str::limit(strip_tags($item['content']), 150) }}
                                @if (strlen(strip_tags($item['content'])) > 150)
                                    <br><a href="/bo-groupe-mo/footer/edit/{{$item['id']}}" class="btn btn-link btn-sm">Voir
                                        plus</a>
                                @endif
                            </td>
                            {{--                        <td>--}}
                            {{--                            <ol>--}}
                            {{--                                <li>{{$item['champs_1']}}</li>--}}
                            {{--                                <li>{{$item['champs_2']}}</li>--}}
                            {{--                                <li>{{$item['champs_3']}}</li>--}}
                            {{--                                <li>{{$item['champs_4']}}</li>--}}
                            {{--                                <li>{{$item['champs_5']}}</li>--}}
                            {{--                                <li>{{$item['champs_6']}}</li>--}}
                            {{--                                <li>{{$item['champs_7']}}</li>--}}
                            {{--                                <li>{{$item['champs_8']}}</li>--}}
                            {{--                                <li>{{$item['champs_9']}}</li>--}}
                            {{--                                <li>{{$item['champs_10']}}</li>--}}
                            {{--                            </ol>--}}
                            {{--                        </td>--}}
                            <td>
                                <table class="table  table-hover table-sm align-middle">
                                    @foreach($footerLogosList as $logo)
                                        @if($item['id'] == $logo['footers_id'])
                                            <tr>
                                                <td style="width: 60px">
                                                    <a class="btn edit-logo" role="button" type="button"
                                                       href="/bo-groupe-mo/footer-logo/edit/{{$logo['id']}}">
                                                        @svg('images/pictos/edit.svg', '')
                                                    </a>
                                                </td>
                                                <td style="width: 60px">
                                                    <form class="delete-logo"
                                                          action="/bo-groupe-mo/footer-logo/delete/{{$logo['id']}}"
                                                          method="post">
                                                        @method('DELETE')
                                                        @csrf
                                                        <button class="btn btn-lg" type="submit">
                                                            @svg('images/pictos/delete.svg', '')
                                                        </button>
                                                    </form>
                                                </td>
                                                <td>{{$logo['id']}}</td>
                                                <td>
                                                    <ul>
                                                        <ol>
                                                            <li><img src="{{$logo['srcLogo']}}" width="50px"
                                                                     class="mx-auto d-block"></li>
                                                            <li>{{ $logo['nameLogo'] }}</li>
                                                            <hr class="my-1">
                                                            <li>Description : {{ $logo['altLogo'] }}</li>
                                                            <li>Taille : {{ $logo['widthLogo'] }}px
                                                                * {{ $logo['heightLogo'] }}
                                                                px
                                                            </li>
                                                        </ol>
                                                    </ul>
                                                </td>
                                                @endif
                                                @endforeach
                                            </tr>
                                </table>
                            </td>
                            <td>
                                <table class="table  table-hover table-sm align-middle">
                                    @foreach($footerNetworks as $network)
                                        @if($item['id'] == $network['footers_id'])
                                            <tr>
                                                <td style="width: 60px">
                                                    <a class="btn edit-logo" role="button" type="button"
                                                       href="/bo-groupe-mo/footer-network/edit/{{$network['id']}}">
                                                        @svg('images/pictos/edit.svg', '')
                                                    </a>
                                                </td>
                                                <td style="width: 60px">
                                                    <form class="delete-logo"
                                                          action="/bo-groupe-mo/footer-network/delete/{{$network['id']}}"
                                                          method="post">
                                                        @method('DELETE')
                                                        @csrf
                                                        <button class="btn btn-lg" type="submit">
                                                            @svg('images/pictos/delete.svg', '')
                                                        </button>
                                                    </form>
                                                </td>
                                                <td>{{$network['id']}}</td>
                                                <td>
                                                    <ul>
                                                        <ol>
                                                            <li><img src="{{$network['srcNetwork']}}" width="30px"
                                                                     class="mx-auto d-block"></li>
                                                            <li>{{ $network['nameNetwork']  }}</li>
                                                            <hr class="my-1">
                                                            <li>Description : {{ $network['altNetwork'] }}</li>
                                                        </ol>
                                                    </ul>
                                                </td>
                                                @endif
                                                @endforeach
                                            </tr>
                                </table>
                            </td>
                        </tr>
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
