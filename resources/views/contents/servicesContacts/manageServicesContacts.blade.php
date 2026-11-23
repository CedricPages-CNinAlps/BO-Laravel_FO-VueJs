<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données des affirmations de contact') }}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.rh'))

            <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
                supprimer des informations.</p>

            @if(Auth::user()->role === config('groupemo.roles.admin') || Auth::user()->role === config('groupemo.roles.super'))
                <a class="btn btn-success add" role="button" type="button" href="{{ route('add-servicescontacts') }}">Nouvelle
                    affirmation de contact</a>
            @endif

            <div class="table-manage">

                <h4 class="py-3">Nombre total d'affirmation de contact : {{ $countServicesContacts }}</h4>

                <table class="table  table-light table-striped table-bordered table-hover table-sm  align-middle">
                    <tr class="align-middle table-secondary text-center">
                        <th>ID</th>
                        @if(Auth::user()->role === config('groupemo.roles.admin') || Auth::user()->role === config('groupemo.roles.super'))
                            <th>EDITER</th>
                            <th>DELETE</th>
                        @endif
                        <th>Service</th>
                        <th>Affirmation</th>
                    </tr>

                    @foreach ($ServicesContacts as $ServiceContact)
                        <tr class="align-top">
                            <td class="text-center" style="width: 60px">{{$ServiceContact['id']}}</td>
                            @if(Auth::user()->role === config('groupemo.roles.admin') || Auth::user()->role === config('groupemo.roles.super'))
                                <td style="width: 60px">
                                    <a class="btn edit-header" role="button" type="button"
                                       href="/bo-groupe-mo/servicescontacts/edit/{{$ServiceContact['id']}}">
                                        @svg('images/pictos/edit.svg', '')
                                    </a>
                                </td>
                                <td style="width: 60px">
                                    <form class="delete-servicescontacts"
                                          action="/bo-groupe-mo/servicescontacts/delete/{{$ServiceContact['id']}}"
                                          method="post">
                                        @method('DELETE')
                                        @csrf
                                        <button class="btn btn-lg" type="submit">
                                            @svg('images/pictos/delete.svg', '')
                                        </button>
                                    </form>
                                </td>
                            @endif
                            <td>{{$ServiceContact['name']}}</td>
                            <td>{{$ServiceContact['affirmation']}}</td>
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
