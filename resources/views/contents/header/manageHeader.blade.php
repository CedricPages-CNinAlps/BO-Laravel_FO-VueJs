<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données Header') }}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
                supprimer des informations.</p>

            @if(Auth::user()->role === config('groupemo.roles.super'))
                <a class="btn btn-success add" role="button" type="button" href="/bo-groupe-mo/header/add">Nouvel
                    onglet</a>
            @endif

            <div class="table-manage">
                <table class="table  table-light table-striped table-bordered table-hover table-sm  align-middle">
                    <tr class="align-middle table-secondary text-center">
                        <th>ID</th>
                        @if(Auth::user()->role === config('groupemo.roles.super'))
                            <th>EDITER</th>
                            <th>SUPPRIMER</th>
                        @endif
                        <th>En ligne</th>
                        <th>NOM DE L'ONGLET</th>
                        <th>ROUTE</th>
                        <th>ICONE</th>
                    </tr>

                    @foreach ($tabs as $tab)
                        <tr>
                            <td class="text-center" style="width: 60px">{{$tab['id']}}</td>
                            @if(Auth::user()->role === config('groupemo.roles.super'))
                                <td style="width: 60px">
                                    <a class="btn edit-header" role="button" type="button"
                                       href="/bo-groupe-mo/header/edit/{{$tab['id']}}">
                                        @svg('images/pictos/edit.svg', '')
                                    </a>
                                </td>
                                <td style="width: 60px">
                                    <form class="delete-header" action="/bo-groupe-mo/header/delete/{{$tab['id']}}"
                                          method="post">
                                        @method('DELETE')
                                        @csrf
                                        <button class="btn btn-lg" type="submit">
                                            @svg('images/pictos/delete.svg', '')
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <form class="manage-header"
                                          action="/bo-groupe-mo/header/manage-update/{{$tab['id']}}"
                                          method="post"
                                          id="visibilityCheck"
                                    >
                                        {{ method_field('PUT') }}
                                        @csrf
                                        @if($tab['visibility'] === 'on')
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
                                </td>
                            @else
                                <td>
                                    @if($tab['visibility'] === 'on')
                                        <p style="display: flex; justify-content: center;">
                                            @svg('images/pictos/editWith.svg', '')
                                        </p>
                                    @else
                                        <p style="display: flex; justify-content: center;">
                                            @svg('images/pictos/unpublied.svg', '')
                                        </p>
                                    @endif
                                </td>
                            @endif
                            <td>{{$tab['onglet']}}</td>
                            <td>
                                <a href="{{config('app.url')}}{{$tab['route']}}" target="_blank">{{$tab['route']}}</a>
                                {{--                                {{$tab['route']}}--}}
                            </td>
                            <td>{{$tab['icon']}}</td>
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
