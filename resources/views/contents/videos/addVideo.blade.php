<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter une video au dossier') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary ml-3" role="button" type="button" href="{{ route('videos.index') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouvelle video</h1>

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

            <form action="{{ route('videos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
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
                            <strong>Video :</strong>
                            <br><i style="font-size: x-small;color: red;font-weight: bold">Poids vidéo admissible maximum 200 Mo</i>
                            <x-input type="file" name="video" class="form-control"
                                     accept=".mp4, .webm, .ogv, .ogg, .ogc, .mov"
                                     placeholder="Video" required/>
                        </div>
{{--                        <div class="form-group flex justify-content-center">--}}
                            {{--                        <video controls width="560" controlsList="nodownload">--}}
                            {{--                            <source id="preview" src="#" type="video/mp4">--}}
                            {{--                        </video>--}}
{{--                        </div>--}}
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <strong>Image video :</strong>
                            <br><i style="font-size: x-small;color: red;font-weight: bold">Poids image admissible maximum 2 Mo</i>
                            <x-input type="file" name="image" class="form-control" placeholder="image" required/>
                        </div>
                    </div>
                    <hr class="my-5">
                    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                        <p class="validation"><strong>Pour confirmer l'ajout d'une video, cliquez sur
                                "Ajouter".</strong>
                        </p>
                        <x-button type="submit" class="btn ml-3 btn-success" style="color: white">Ajouter</x-button>
                    </div>
                </div>

            </form>

        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('videos.index') }}"
                       style="margin-bottom: 40px; color: white">Retour à la synthèse</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif
    </section>

</x-app-layout>
