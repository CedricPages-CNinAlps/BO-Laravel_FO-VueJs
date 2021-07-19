<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'une image') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary ml-3" role="button" type="button" href="/bo-groupe-mo/image/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Edition image</h1>

        <form class="manage-jumbotron" action="/bo-groupe-mo/image/update/{{$editImage['id']}}" method="post">
            {{ method_field('PUT') }}
            @csrf

            <div class="row g-3">
                <div class="col-sm-12">
                    <h5>Nom</h5>
                    <p style="color: red">Attention ne pas change l'extension du fichier ( .jpg / .png / .svg / ... )</p>
                    <x-input type="text" class="form-control" name="name" placeholder="Nom"
                             value="{{$editImage['name']}}" required></x-input>
                </div>
            </div>

            <hr class="my-5">

            <p class="validation"><strong>Pour confirmer la mise à jour, cliquez sur "Update".</strong></p>
            <x-button class="ml-3 btn-success">
                {{ __('Update') }}
            </x-button>
        </form>

    </section>

</x-app-layout>
