<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données des utilisateurs') }}
        </h2>
    </x-slot>

    <section class="container text-center">
        @if(Auth::user()->role !== 'reader' && Auth::user()->role!== 'editor')

            <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
                supprimer des informations.</p> <br>

            <div class="table-manage">
                <table class="table table-light table-striped table-hover table-sm align-middle">
                    <tr class="align-middle table-secondary text-center">
                        <th>ID</th>
                        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'superAdmin')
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
                                @if(Auth::user()->role === "superAdmin" && $user['role'] !== "superAdmin")
                                    <a class="btn edit-header" role="button" type="button"
                                       href="/bo-groupe-mo/user/edit/{{$user['id']}}">
                                        @svg('images/pictos/edit.svg', '')
                                    </a>
                                @elseif( Auth::user()->role === "admin" && $user['role'] !== "superAdmin" && $user['role'] !== "admin")
                                    <a class="btn edit-header" role="button" type="button"
                                       href="/bo-groupe-mo/user/edit/{{$user['id']}}">
                                        @svg('images/pictos/edit.svg', '')
                                    </a>
                                @endif
                            </td>
                            <td style="width: 60px">
                                @if(Auth::user()->role === "superAdmin" && $user['role'] !== "superAdmin")
                                    <form class="delete-activity" action="/bo-groupe-mo/user/delete/{{$user['id']}}"
                                          method="post">
                                        @method('DELETE')
                                        @csrf
                                        <button class="btn btn-lg" type="submit">
                                            @svg('images/pictos/delete.svg', '')
                                        </button>
                                    </form>
                                @elseif( Auth::user()->role === "admin" && $user['role'] !== "superAdmin" && $user['role'] !== "admin")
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
                            <td>@switch($user['role'])
                                    @case('admin')
                                    Administrateur
                                    @break
                                    @case('editor')
                                    Editeur
                                    @break
                                    @case('reader')
                                    Lecteur
                                    @break
                                    @case('superAdmin')
                                    Super administrateur
                                    @break
                                @endswitch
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
