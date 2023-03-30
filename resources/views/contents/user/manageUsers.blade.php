<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données des utilisateurs') }}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">
        @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role !== env('USER_EDITOR') && Auth::user()->role !== env('USER_COMMERCE') && Auth::user()->role !== env('USER_RH'))

            <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
                supprimer des informations.</p>

            @if(Auth::user()->role === env('USER_SUPER') || Auth::user()->role === env('USER_ADMIN'))
                <a class="btn btn-success add" role="button" type="button"
                   href="{{ route('user-register', Auth::user()->role) }}">Ajout d'utilisateur</a>
            @endif

            <div class="table-manage">
                <table class="table table-light table-striped table-bordered table-hover table-sm align-middle">
                    <tr class="align-middle table-secondary text-center">
                        <th>ID</th>
                        @if(Auth::user()->role === env('USER_ADMIN') || Auth::user()->role === env('USER_SUPER'))
                            <th>EDITER</th>
                        @endif
                        <th>DELETE</th>
                        <th>NOM</th>
                        <th>email</th>
                        <th>rôle</th>
                        <th>mail confirmé</th>
                        <th>date de création</th>
                        <th>mise à jour</th>
                    </tr>

                    @foreach ($users as $user)
                        <tr>
                            <td class="text-center" style="width: 60px">{{$user['id']}}</td>
                            <td style="width: 60px">
                                @if(Auth::user()->role === env('USER_SUPER') && $user['role'] !== env('USER_SUPER'))
                                    <a class="btn edit-header" role="button" type="button"
                                       href="/bo-groupe-mo/user/edit/{{$user['id']}}">
                                        @svg('images/pictos/edit.svg', '')
                                    </a>
                                @elseif( Auth::user()->role === env('USER_ADMIN') && $user['role'] !== env('USER_SUPER'))
                                    <a class="btn edit-header" role="button" type="button"
                                       href="/bo-groupe-mo/user/edit/{{$user['id']}}">
                                        @svg('images/pictos/edit.svg', '')
                                    </a>
                                @endif
                            </td>
                            <td style="width: 60px">
                                @if($user['role'] !== env('USER_SUPER'))
                                    <form class="delete-activity" action="/bo-groupe-mo/user/delete/{{$user['id']}}"
                                          method="post">
                                        @method('DELETE')
                                        @csrf
                                        <button class="btn btn-lg" type="submit">
                                            @svg('images/pictos/delete.svg', '')
                                        </button>
                                    </form>
                                @elseif( Auth::user()->role === env('USER_ADMIN') && $user['role'] !== env('USER_SUPER') && $user['role'] !== env('USER_ADMIN'))
                                    <form class="delete-activity" action="/bo-groupe-mo/user/delete/{{$user['id']}}"
                                          method="post">
                                        @method('DELETE')
                                        @csrf
                                        <button class="btn btn-lg" type="submit">
                                            @svg('images/pictos/delete.svg', '')
                                        </button>
                                    </form>
                                @endif
                            </td>
                            <td>{{$user['name']}}</td>
                            <td>{{$user['email']}}</td>
                            <td>
                                @if((Auth::user()->role === env('USER_ADMIN') && $user['role'] !== env('USER_ADMIN') && $user['role'] !== env('USER_SUPER')) || (Auth::user()->role === env('USER_SUPER') && $user['role'] !== env('USER_SUPER')))
                                    <form class="manage-user" action="/bo-groupe-mo/user/manage-update/{{$user['id']}}"
                                          method="post">
                                        {{ method_field('PUT') }}
                                        @csrf
                                        <div  class="row" style="align-items: center">
                                            <div class="col-sm-8">
                                                <select name="role" id="role" class="up rounded-md shadow-md"
                                                        style="width: 190px !important; height: 42px !important;">
                                                    <option value="{{$user['role']}}">
                                                        @switch($user['role'])
                                                            @case(env('USER_ADMIN'))
                                                            Act : Administrateur
                                                            @break
                                                            @case(env('USER_EDITOR'))
                                                            Act : Editeur
                                                            @break
                                                            @case(env('USER_COMMERCE'))
                                                            Act : Commercial
                                                            @break
                                                            @case(env('USER_READER'))
                                                            Act : Lecteur
                                                            @break
                                                            @case(env('USER_RH'))
                                                            Act : RH
                                                            @break
                                                        @endswitch
                                                    </option>
                                                    @foreach($userRoles as $role)
                                                        <option value="{{$role}}" style="width: 230px !important;">
                                                            @switch($role)
                                                                @case(env('USER_ADMIN'))
                                                                Administrateur
                                                                @break
                                                                @case(env('USER_EDITOR'))
                                                                Editeur
                                                                @break
                                                                @case(env('USER_COMMERCE'))
                                                                Commercial
                                                                @break
                                                                @case(env('USER_READER'))
                                                                Lecteur
                                                                @break
                                                                @case(env('USER_RH'))
                                                                RH
                                                                @break
                                                            @endswitch
                                                        </option>
                                                    @endforeach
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
                                    @switch($user['role'])
                                        @case(env('USER_SUPER'))
                                        Super administrateur
                                        @break
                                        @case(env('USER_ADMIN'))
                                        Administrateur
                                        @break
                                    @endswitch
                                @endif
                            </td>
                            <td>{{$user['email_verified_at']}}</td>
                            <td>{{$user['created_at']}}</td>
                            <td>{{$user['updated_at']}}</td>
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
