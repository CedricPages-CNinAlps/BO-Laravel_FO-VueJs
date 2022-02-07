<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données des utilisateur') }}
        </h2>
    </x-slot>

    <section class="container text-center">

        <p class="intro text-justify">Interface permettant la gestion des contenue de la table, ajouter, éditer ou
            supprimer des informations.</p> <br>

        <div class="table-manage">
            <table class="table table-light table-striped table-hover table-sm align-middle">
                <tr class="align-middle table-secondary text-center">
                    <th>ID</th>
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
                        <td>{{$user['role']}}</td>
                        <td>{{$user['email_verified_at']}}</td>
                        <td>{{$user['created_at']}}</td>
                        <td>{{$user['updated_at']}}</td>
                    </tr>
                @endforeach

            </table>
        </div>

    </section>

</x-app-layout>
