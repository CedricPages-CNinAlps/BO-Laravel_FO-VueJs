<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer mes informations d\'utilisateur du backoffice') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center" style="padding-right: 100px; padding-left: 100px">

            <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('dashboard') }}"
               style="margin-bottom: 40px">Retour au dashboard</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">
                Edition de mes informations {{$editMyInfoUser['name']}}</h1>

            <hr class="my-5">

            <form class="manage-user" action="/bo-groupe-mo/user/update-my-information/{{$editMyInfoUser['id']}}" method="post">
                {{ method_field('PUT') }}
                @csrf

                <h2 class="font-semibold text-l text-gray-800 leading-tight">
                    Informations générales
                </h2>

                <div class="row g-3">
                    <div class="col-sm-4">
                        <h5>Nom d'utilisateur</h5>
                        <x-input type="text" class="form-control" name="name" placeholder="Nom"
                                 value="{{$editMyInfoUser['name']}}"></x-input>
                    </div>


                    <div class="col-sm-8">
                        <h5>Email</h5>
                        <x-input type="email" class="form-control" name="email" placeholder="Email"
                                 value="{{$editMyInfoUser['email']}}"></x-input>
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
    </section>
</x-app-layout>
