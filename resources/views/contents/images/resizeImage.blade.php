<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter une image au dossier') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        <div class="container">
            <h1>Resize Image Uploading Demo</h1>
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($message = Session::get('success'))
                <div class="alert alert-success alert-block">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <strong>{{ $message }}</strong>
                </div>
{{--                <div class="row">--}}
{{--                    <div class="col-md-4">--}}
{{--                        <strong>Original Image:</strong>--}}
{{--                        <br/>--}}
{{--                        <img src="/images/{{ Session::get('name') }}"/>--}}
{{--                    </div>--}}
{{--                    <div class="col-md-4">--}}
{{--                        <strong>Thumbnail Image:</strong>--}}
{{--                        <br/>--}}
{{--                        <img src="/images/import/other/{{ Session::get('name') }}"/>--}}
{{--                    </div>--}}
{{--                </div>--}}
            @endif

{{--            {!! Form::open(array('route' => 'resizeImagePost','enctype' => 'multipart/form-data')) !!}--}}
{{--            <div class="row">--}}

{{--                <div class="col-xs-12 col-sm-12 col-md-12">--}}
{{--                    {{ Form::label('folder', 'Choisir le dossier de rattachement .....')}}--}}
{{--                    {!! Form::select('folder', $directories, "other", ['class' => 'up rounded-md shadow-md']) !!}--}}
{{--                    <select name="folder" id="folder" class="up rounded-md shadow-md" required>--}}
{{--                        --}}{{----}}{{--                            Valeur par défaut sur Other --}}
{{--                        <option value="other">Choisir le dossier de rattachement .....</option>--}}
{{--                        @foreach($directories as $directory)--}}
{{--                            <option--}}
{{--                                value="{{$directory}}">--}}
{{--                                --}}{{----}}{{--                                {{ ucfirst($directory)}}--}}
{{--                                @switch(ucfirst($directory))--}}
{{--                                    @case('Activities')--}}
{{--                                        Activités/Services--}}
{{--                                        @break--}}
{{--                                    @case('Agencies')--}}
{{--                                        Agences--}}
{{--                                        @break--}}
{{--                                    @case('Brands')--}}
{{--                                        Marques--}}
{{--                                        @break--}}
{{--                                    @case('Employees')--}}
{{--                                        Employés--}}
{{--                                        @break--}}
{{--                                    @case('Jumbotrons')--}}
{{--                                        Jumbotrons--}}
{{--                                        @break--}}
{{--                                    @case('Logos')--}}
{{--                                        Logos--}}
{{--                                        @break--}}
{{--                                    @case('Networks')--}}
{{--                                        Réseaux sociaux--}}
{{--                                        @break--}}
{{--                                    @case('Other')--}}
{{--                                        Autres--}}
{{--                                        @break--}}
{{--                                    @case('Pillars')--}}
{{--                                        Piliers--}}
{{--                                        @break--}}
{{--                                    @case('Post-articles')--}}
{{--                                        Images en-tête articles--}}
{{--                                        @break--}}
{{--                                    @case('Products')--}}
{{--                                        Produits--}}
{{--                                        @break--}}
{{--                                    @case('Teams')--}}
{{--                                        Equipes--}}
{{--                                        @break--}}
{{--                                    @case('Qrcode')--}}
{{--                                        QR-Codes--}}
{{--                                        @break--}}
{{--                                @endswitch--}}
{{--                            </option>--}}
{{--                        @endforeach--}}
{{--                    </select>--}}
{{--                    <p><i style="color: red"><strong> &uarr; &uarr; &uarr; Attention : le dossier défini l'URL--}}
{{--                                d'accès à--}}
{{--                                l'image, &uarr; &uarr; &uarr; <br>celui-ci est <u>définitif lors de l'ajout et ne--}}
{{--                                    peut-être modifié après</u></strong></i></p>--}}
{{--                </div>--}}


{{--                <div class="col-md-4">--}}
{{--                    <br/>--}}
{{--                    {!! Form::text('name', null,array('class' => 'form-control','placeholder'=>'Add Title')) !!}--}}
{{--                </div>--}}
{{--                <div class="col-md-12">--}}
{{--                    <br/>--}}
{{--                    {!! Form::file('image', array('class' => 'image')) !!}--}}
{{--                </div>--}}
{{--                <div class="col-md-12">--}}
{{--                    <br/>--}}
{{--                    <button type="submit" class="btn btn-success">Upload Image</button>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            {!! Form::close() !!}--}}


            <form action="resizeImagePost" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <select name="folder" id="folder" class="up rounded-md shadow-md" required>
                            {{--                            Valeur par défaut sur Other --}}
                            <option value="other">Choisir le dossier de rattachement .....</option>
                            @foreach($directories as $directory)
                                <option
                                    value="{{$directory}}">
                                    {{--                                {{ ucfirst($directory)}}--}}
                                    @switch(ucfirst($directory))
                                        @case('Activities')
                                            Activités/Services
                                            @break
                                        @case('Agencies')
                                            Agences
                                            @break
                                        @case('Brands')
                                            Marques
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
                                        @case('Pillars')
                                            Piliers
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
                                        @case('Qrcode')
                                            QR-Codes
                                            @break
                                    @endswitch
                                </option>
                            @endforeach
                        </select>
                        <p><i style="color: red"><strong> &uarr; &uarr; &uarr; Attention : le dossier défini l'URL
                                    d'accès à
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
                            <strong>Image (Taille max 2 MO) :</strong>
                            <br><a class="btn btn-warning my-2 add" role="button" type="button"
                                   href="https://compressjpeg.com/" target="_blank">Outil de compression d'image (1)</a>
                            <a class="btn btn-warning my-2 add" role="button" type="button" target="_blank"
                               href="https://www.websiteplanet.com/fr/webtools/imagecompressor/#:~:text=Le%20Compresseur%20PNG%2FJPG%20est,cela%20affecte%20%C3%A9galement%20la%20qualit%C3%A9.">Outil
                                de compression d'image (2)</a>
                            <x-input type="file" name="image" class="form-control" placeholder="image"/>
                        </div>
                        <div class="form-group flex justify-content-center">
                            <img id="previewImage" class="img-fluid" src="#" alt="" width="400 px">
                        </div>
                    </div>

                    <hr class="my-5">
                    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                        <p class="validation"><strong>Pour confirmer l'ajout d'une image, cliquez sur
                                "Ajouter".</strong>
                        </p>
                        <x-button type="submit" class="btn ml-3 btn-success" style="color: white">Ajouter</x-button>
                    </div>
                </div>

            </form>
        </div>
    </section>

</x-app-layout>
