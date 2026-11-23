<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un bloc catégorie') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('homepage-manage') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Bloc catégorie édition</h1>

            <form class="manage-homepage" action="/bo-groupe-mo/home-page/update/{{$editLimit['id']}}"
                  method="post">
                {{ method_field('PUT') }}
                @csrf

                <div>

                    <h2 class="font-semibold text-l text-gray-800 leading-tight">
                        Informations générales
                    </h2>

                    <div class="row g-3">
                        <div class="col-sm-3">
                            <h5>Valeur du filtre</h5>
                            <select name="category" id="category" class="up rounded-md shadow-md"
                                    required>
                                <option value="{{$editLimit['category']}}">
                                    Act : {{$editLimit['category']}}
                                </option>
                                @foreach($categories as $category)
                                    <option value="{{$category}}"
                                            style="width: 230px !important;">
                                        {{$category}}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-5">
                            <h5>Url page catégorie sur le MO-Shop :</h5>
                            <x-input type="text" class="form-control" name="linkshop"
                                     placeholder="URL MO-Shop"
                                     value="{{$editLimit['linkshop']}}">{{$editLimit['linkshop']}}</x-input>
                        </div>

                        <div class="col-sm-4">
                            <h5>Lien de l'image</h5>
                            <x-input id="imgSelect" type="text" class="form-control" name="img"
                                     placeholder="URL image" list="imageList"
                                     value="{{$editLimit['img']}}"
                                     required>{{$editLimit['img']}}</x-input>
                            {{--                            <x-input type="text" class="form-control" name="img"--}}
                            {{--                                     placeholder="URL image extérieure au site"--}}
                            {{--                                     list="imageList" required></x-input>--}}
                            <datalist id="imageList" class="up rounded-md shadow-md">
                                @foreach($directories as $directory)
                                    @foreach($images as $image)
                                        @if (str_contains($image['path'], $directory) && $directory == "other")
                                            <option id="urlImg_{{$image['path']}}" value="{{$image['path']}}">
                                                Nom : {{$image['name']}}
                                            </option>

                                        @endif
                                    @endforeach
                                @endforeach
                            </datalist>
                        </div>

                        <div class="col-sm-12" style="display: flex; justify-content: space-evenly">
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image actuelle</h5>
                                <img src="{{$editLimit['img']}}" style="height: auto; width: 300px !important;">
                                @foreach($images as $image)
                                    @if ($image['path'] === $editLimit['img'])
                                        <p>{{$image['name']}}</p>
                                    @endif
                                @endforeach
                            </div>
                            <div class="vr" style="height: auto !important;"></div>
                            <div style="display: flex;flex-direction: column;align-items: center">
                                <h5>Image changée</h5>
                                <img id="imgChoozen" alt="Choisissez votre nouvelle image" src=""
                                     style="height: auto; width: 300px !important;"/>
                                <script>
                                    $(document).ready(function () {
                                        $("#imgSelect").change(function () {
                                            var src = $(this).val();
                                            $('#imgChoozen').attr('src', src);
                                        });
                                    });
                                </script>

                            </div>
                        </div>

                        <div class="col-sm-12">
                            <h5>Description de l'image</h5>
                            <x-input type="text" class="form-control" name="alt" placeholder="Description"
                                     value="{{$editLimit['alt']}}" required></x-input>
                        </div>

                    </div>

                    <hr class="my-5">

                    <p class="validation"><strong>Après tous changements</strong> dans les champs
                        d'informations,<strong>cliquez
                            sur
                            "Mettre à jour"</strong>.</p>
                    <x-button class="ml-3 btn-success" style="color: white">
                        {{ __('Mettre à jour') }}
                    </x-button>
                </div>
            </form>

        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('homepage-manage') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>
</x-app-layout>
