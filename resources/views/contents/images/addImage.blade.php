<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter une image au dossier') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
            <a class="comeback btn btn-primary ml-3" role="button" type="button" href="{{ route('pictures.index') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouvelle image</h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> Il y a eu un soucis avec votre import d'image.<br><br>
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
                            {{--                            Valeur par défaut sur Other --}}
                            <option value="other">Choisir le dossier de rattachement .....</option>
                            @foreach($directories as $directory)
                                @if(Auth::user()->role !== config('groupemo.roles.rh'))
                                    <option
                                        value="{{$directory}}">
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
                                            @default
                                                {{ $directory }}
                                        @endswitch
                                    </option>
                                @else
                                    @if($directory === 'teams' || $directory === 'employees')
                                    <option
                                        value="{{$directory}}">
                                        @switch(ucfirst($directory))
                                            @case('Employees')
                                                Employés
                                                @break
                                            @case('Teams')
                                                Equipes
                                                @break
                                        @endswitch
                                    </option>
                                    @endif
                                @endif
                            @endforeach
                        </select>
                        <p><i style="color: red"><strong> &uarr; &uarr; &uarr; Attention : le dossier défini l'URL
                                    d'accès à
                                    l'image, &uarr; &uarr; &uarr; <br>celui-ci est <u>définitif lors de l'ajout et ne
                                        peut-être modifié après</u></strong></i></p>
                    </div>

                    <div class="col-xs-8 col-sm-8 col-md-8">
                        <div class="form-group">
                            <strong>Nom :</strong>
                            <x-input type="text" name="name" class="form-control" placeholder="Name"/>
                        </div>
                    </div>
                    <div class="col-xs-2 col-sm-2 col-md-2">
                        <div class="form-group">
                            <strong>Orientation test</strong>
                            <select name="orientation" id="choosen" class="up rounded-md shadow-md">
                                <option value="" class="selected">Orientation .....</option>
                                <option value="paysage">Paysage/Horizontale</option>
                                <option value="portrait">Portrait/Verticale</option>
                                @if(Auth::user()->role !== config('groupemo.roles.rh'))
                                    <option value="personalized">Personnalisé</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="col-xs-2 col-sm-2 col-md-2" id="paysage">
                        <div class="form-group">
                            <strong>Taille voulue test</strong>
                            <select name="tallpaysage" id="tallpaysage" class="up rounded-md shadow-md">
                                <option>Taille (l*h) ...</option>
                                @if(Auth::user()->role !== config('groupemo.roles.rh'))
                                    <option value="xs">X-small (120 * 90 px)</option>
                                    <option value="s">Small (240 * 180 px)</option>
                                    <option value="m">Medium (480 * 360 px)</option>
                                    <option value="l">Large (960 * 720 px)</option>
                                    <option value="xl">X-large (1200 * 900 px)</option>
                                    <option value="2xl">XX-large (1920 * 1440 px)</option>
                                    <option value="3xl">XX-large (2400 * 1800 px)</option>
                                @else
                                    <option value="xs">X-small (120 * 90 px)</option>
                                    <option value="s">Small (240 * 180 px)</option>
                                    <option value="m">Medium (480 * 360 px)</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-xs-2 col-sm-2 col-md-2" id="portrait">
                        <div class="form-group">
                            <strong>Taille voulue test</strong>
                            <select name="tallportrait" id="tallportrait" class="up rounded-md shadow-md">
                                <option>Taille (l*h) ...</option>
                                @if(Auth::user()->role !== config('groupemo.roles.rh'))
                                    <option value="xs">X-small (120 * 90 px)</option>
                                    <option value="s">Small (240 * 180 px)</option>
                                    <option value="m">Medium (480 * 360 px)</option>
                                    <option value="l">Large (960 * 720 px)</option>
                                    <option value="xl">X-large (1200 * 900 px)</option>
                                @else
                                    <option value="xs">X-small (120 * 90 px)</option>
                                    <option value="s">Small (240 * 180 px)</option>
                                    <option value="m">Medium (480 * 360 px)</option>
                                @endif
                                {{--                                <option value="2xl">XX-large (1920 * 1440 px)</option>--}}
                                {{--                                <option value="3xl">XX-large (2400 * 1800 px)</option>--}}
                            </select>
                        </div>
                    </div>

                    <div id="personalized">
                        <div class="col-xs-12 col-sm-12 col-md-12"
                             style="display: flex; align-items: flex-end; justify-content: space-between">
                            <strong>Dimensions personnalisées => Largeur ou Hauteur :</strong>
                            <div class="col-xs-4 col-sm-4 col-md-4">
                                <div class="form-group">
                                    <strong>Largeur <i style="font-size: xx-small">(Facultatif)</i></strong>
                                    <x-input type="number" name="width" class="form-control" placeholder="Largeur"/>
                                </div>
                            </div>
                            <div class="col-xs-4 col-sm-4 col-md-4">
                                <div class="form-group">
                                    <strong>Hauteur <i style="font-size: xx-small">(Facultatif)</i></strong>
                                    <x-input type="number" name="height" class="form-control" placeholder="Hauteur"/>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <br>
                            <strong>Détail :</strong>
                            <textarea class="form-control" style="height:150px" name="detail"
                                      placeholder="Detail"></textarea>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <br>
                            <strong>Image (Taille max 8 MO) :</strong>
                            <x-input type="file" name="image" class="form-control" placeholder="image"/>
                        </div>
                        <div class="form-group flex justify-content-center">
                            <img id="previewImage" class="img-fluid" src="#" alt="" width="400 px">
                        </div>
                        <br>
                        <i style="font-size: small">Si l'image excède 8 Mo</i>
                        <br>
                        <a class="btn btn-warning my-2" role="button" type="button"
                           href="https://compressjpeg.com/" target="_blank"><i style="font-size: small">Outil de
                                compression d'image (1)</i></a>
                        <a class="btn btn-warning my-2" role="button" type="button" target="_blank"
                           href="https://www.websiteplanet.com/fr/webtools/imagecompressor/#:~:text=Le%20Compresseur%20PNG%2FJPG%20est,cela%20affecte%20%C3%A9galement%20la%20qualit%C3%A9."><i
                                style="font-size: small">Outil
                                de compression d'image (2)</i></a>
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

            <script @nonce>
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

                $(document).ready(function () {
                    hideAll();
                    $("#choosen").change(function (e) {
                        hideAll();
                        $(e.target.options).removeClass();
                        var $selectedOption = $(e.target.options[e.target.options.selectedIndex]);
                        $selectedOption.addClass('selected');
                        $('#' + $selectedOption.val()).show();
                    });
                });

                function hideAll() {
                    $("#personalized").hide();
                    $("#paysage").hide();
                    $("#portrait").hide();
                }
            </script>
        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('pictures.index') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>

</x-app-layout>
