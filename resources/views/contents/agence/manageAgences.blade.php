<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données d\'Agences') }}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">
        @if (Auth::user()->role !== config('groupemo.roles.rh'))

        <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
            supprimer des informations.</p>

        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
            <a class="btn btn-success add" role="button" type="button" href="{{ route('add-agence') }}">Nouvelle
                agence</a>
        @endif

        <div class="table-manage">
            <table class="table  table-light table-striped table-bordered table-hover table-sm  align-middle">
                <tr class="align-middle table-secondary text-center">
                    <th>ID</th>
                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                        <th>EDITER</th>
                    @endif
                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                        <th>SUPPRIMER</th>
                    @endif
                    <th>NOM</th>
                    <th>LOCALISATION</th>
                    <th>Latitude</th>
                    <th>Longitude</th>
                    <th>Phone number</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Postal Code</th>
                    <th>City</th>
                    <th>Country</th>
                    <th>Open hours Monday-Thursday</th>
                    <th>Open hours Friday</th>
                    <th>Open hours Saturday</th>
                    <th>ALT Logo</th>
                    <th>Visuel</th>
                </tr>

                @foreach ($agences as $agence)
                    <tr>
                        <td class="text-center" style="width: 60px">{{$agence['id']}}</td>
                        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                            <td style="width: 60px">
                                <a class="btn edit-header" role="button" type="button"
                                   href="/bo-groupe-mo/agence/edit/{{$agence['id']}}">
                                    @svg('images/pictos/edit.svg', '')
                                </a>
                        </td>
                        @endif
                        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                            <td style="width: 60px">
                                <form class="delete-agence" action="/bo-groupe-mo/agence/delete/{{$agence['id']}}"
                                      method="post">
                                    @method('DELETE')
                                    @csrf
                                    <button class="btn btn-lg" type="submit">
                                        @svg('images/pictos/delete.svg', '')
                                    </button>
                                </form>
                            </td>
                        @endif
                        <td>{{$agence['name']}}</td>
                        <td>{{$agence['localisation']}}</td>
                        <td>{{$agence['latitude']}}</td>
                        <td>{{$agence['longitude']}}</td>
                        <td>{{$agence['phone']}}</td>
                        <td>{{$agence['mail']}}</td>
                        <td>{{$agence['address']}}</td>
                        <td>{{$agence['postal_code']}}</td>
                        <td>{{$agence['city']}}</td>
                        <td>{{$agence['country']}}</td>
                        <td>{{$agence['hours_week']}}</td>
                        <td>{{$agence['hours_end_week']}}</td>
                        <td>{{$agence['hours_weekend']}}</td>
                        <td>{{$agence['alt']}}</td>
                        <td><img src="{{$agence['logo']}}" width="100px"></td>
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

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette
                page</h1>
        @endif
    </section>

</x-app-layout>
