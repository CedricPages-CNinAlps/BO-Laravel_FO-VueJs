<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un utilisateur du backoffice') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">
        @if(Auth::user()->role !== 'reader' && Auth::user()->role !== 'editor' && $editUser['role'] !== 'superAdmin')

            <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('users-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">
                Utilisateur {{$editUser['name']}} édition</h1>

            <hr class="my-5">

            <form class="manage-user" action="/bo-groupe-mo/user/update/{{$editUser['id']}}" method="post">
                {{ method_field('PUT') }}
                @csrf

                <h2 class="font-semibold text-l text-gray-800 leading-tight">
                    Informations générales
                </h2>

                <div class="row g-3">
                    <div class="col-sm-3">
                        <h5>Rôle</h5>
                        <select name="role" id="role" class="up rounded-md shadow-md" style="width: 200px !important;">
                            <option value="{{$editUser['role']}}" style="width: 200px !important;">
                                @switch($editUser['role'])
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
                            </option>
                            @foreach($userRoles as $role)
                                <option value="{{$role}}" style="width: 200px !important;">
                                    @switch($role)
                                        @case('admin')
                                        Administrateur
                                        @break
                                        @case('editor')
                                        Editeur
                                        @break
                                        @case('reader')
                                        Lecteur
                                        @break
                                    @endswitch
                                </option>
                            @endforeach
                            @if(Auth::user()->role === 'superAdmin')
                                <option value="superAdmin" style="width: 200px !important;">Super administrateur</option>
                            @endif
                        </select>
                    </div>

                    <div class="col-sm-4">
                        <h5>Nom d'utilisateur</h5>
                        <x-input type="text" class="form-control" name="name" placeholder="Nom"
                                 value="{{$editUser['name']}}"></x-input>
                    </div>


                    <div class="col-sm-5">
                        <h5>Email</h5>
                        <x-input type="email" class="form-control" name="email" placeholder="Email"
                                 value="{{$editUser['email']}}"></x-input>
                    </div>

                    <hr class="my-5">

                    <div class="col-sm-12">
                        <p class="validation"><strong>Après tous changements</strong> dans les champs
                            d'informations,<strong>cliquez
                                sur
                                "Mettre à jour"</strong>.</p>
                        <x-button class="ml-3 btn-success" style="color: white">
                            {{ __('Mettre à jour') }}
                        </x-button>
                    </div>
                </div>
            </form>

            @if(Auth::user()->role !== 'reader' && Auth::user()->role!== 'editor')
                <div class="container text-center">
                    <p class="caution"><strong>Si vous voulez supprimer la carte, cliquez sur "Supprimer".</strong></p>
                    <form class="delete-user" action="/bo-groupe-mo/user/delete/{{$editUser['id']}}"
                          method="post">
                        @method('DELETE')
                        @csrf
                        <x-button class="ml-3 btn btn-danger" type="submit"
                                  style="color: white">{{ __('Supprimer') }}</x-button>
                    </form>
                </div>
            @endif
        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('users-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>
</x-app-layout>
