<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter une image au dossier') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary ml-3" role="button" type="button" href="{{ route('pictures.index') }}"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouvelle image</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pictures.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                    <select name="folder" id="folder" class="up rounded-md shadow-md" required>
                        <option value="">Choisir le dossier de rattachement .....</option>
                        @foreach($directories as $directory)
                            <option
                                value="{{$directory}}">
{{--                                {{ ucfirst($directory)}}--}}
                                @switch(ucfirst($directory))
                                    @case('Agencies')
                                    Agences
                                    @break
                                    @case('Employees')
                                    Employés
                                    @break
                                    @case('Jumbotrons')
                                    Jumbotrons
                                    @break
                                    @case('Logos')
                                    Logos
                                    @break
                                    @case('Networks')
                                    Réseaux sociaux
                                    @break
                                    @case('Other')
                                    Autres
                                    @break
                                    @case('Post-articles')
                                    Images en-tête articles
                                    @break
                                    @case('Products')
                                    Produits
                                    @break
                                    @case('Teams')
                                    Equipes
                                    @break
                                @endswitch
                            </option>
                        @endforeach
                    </select>
                    <p><i style="color: red"><strong> &uarr; &uarr; &uarr; Attention : le dossier défini l'URL d'accès à
                                l'image, &uarr; &uarr; &uarr; <br>celui-ci est <u>définitif lors de l'ajout et ne
                                    peut-être modifié après</u></strong></i></p>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="form-group">
                        <strong>Nom :</strong>
                        <x-input type="text" name="name" class="form-control" placeholder="Name"/>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="form-group">
                        <strong>Détail :</strong>
                        <textarea class="form-control" style="height:150px" name="detail"
                                  placeholder="Detail"></textarea>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="form-group">
                        <strong>Image :</strong>
                        <br><a class="btn btn-warning my-2" role="button" type="button"
                               href="https://compressjpeg.com/">Outil de compression d'image</a>
                        <x-input type="file" name="image" class="form-control" placeholder="image"/>
                    </div>
                    <div class="form-group flex justify-content-center">
                        <img id="previewImage" class="img-fluid" src="#" alt="" width="400 px">
                    </div>
                </div>
                <hr class="my-5">
                <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                    <p class="validation"><strong>Pour confirmer l'ajout d'une image, cliquez sur "Ajouter".</strong>
                    </p>
                    <x-button type="submit" class="btn ml-3 btn-success" style="color: white">Ajouter</x-button>
                </div>
            </div>

        </form>

        {{--        <form method="POST" action="{{ route('image.store') }}" enctype="multipart/form-data">--}}
        {{--            @csrf--}}

        {{--            <div class="row g-3">--}}
        {{--                <div class="col-sm-6">--}}
        {{--                    <x-label for="folder" class="form-label">Téléchargement du fichier</x-label>--}}
        {{--                    <div class="form-group{{ $errors->has('image') ? ' is-invalid' : '' }}">--}}
        {{--                        <div class="custom-file">--}}
        {{--                            <input type="file" id="image" name="image"--}}
        {{--                                   class="{{ $errors->has('image') ? ' is-invalid ' : '' }}custom-file-input" required>--}}
        {{--                            <x-label class="custom-file-label" for="image"></x-label>--}}
        {{--                            @if ($errors->has('image'))--}}
        {{--                                <div class="invalid-feedback">--}}
        {{--                                    {{ $errors->first('image') }}--}}
        {{--                                </div>--}}
        {{--                            @endif--}}
        {{--                        </div>--}}
        {{--                        <br>--}}
        {{--                    </div>--}}
        {{--                </div>--}}

        {{--                <div class="col-sm-6">--}}
        {{--                    <x-label for="folder" class="form-label">Dossier de ratachement de l'image</x-label>--}}
        {{--                    <select name="folder" id="folder" class="up rounded-md shadow-md" required>--}}
        {{--                        <option value="">Choisir le dossier de rattachement .....</option>--}}
        {{--                        @foreach($directories as $directory)--}}
        {{--                            <option value="{{$directory}}">{{ ucfirst(str_replace("public/assets/","",$directory)) }}</option>--}}
        {{--                        @endforeach--}}
        {{--                    </select>--}}
        {{--                </div>--}}

        {{--                <div class="form-group flex justify-content-center">--}}
        {{--                    <img id="preview" class="img-fluid" src="#" alt="" width="400 px">--}}
        {{--                </div>--}}
        {{--            </div>--}}

        {{--            <hr class="my-5">--}}

        {{--            <p class="validation"><strong>Pour confirmer l'ajout d'une image, cliquez sur "Ajouter".</strong></p>--}}
        {{--            <x-button class="ml-3 btn-success">--}}
        {{--                {{ __('Ajouter') }}--}}
        {{--            </x-button>--}}
        {{--        </form>--}}

        <script>
            $(() => {
                $('input[type="file"]').on('change', (e) => {
                    let that = e.currentTarget
                    if (that.files && that.files[0]) {
                        $(that).next('.custom-file-label').html(that.files[0].name)
                        let reader = new FileReader()
                        reader.onload = (e) => {
                            $('#previewImage').attr('src', e.target.result)
                        }
                        reader.readAsDataURL(that.files[0])
                    }
                })
            })
        </script>

    </section>

</x-app-layout>
