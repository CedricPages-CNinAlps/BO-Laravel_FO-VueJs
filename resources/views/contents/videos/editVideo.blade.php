<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un contenu') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('videos.index') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Video édition</h1>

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

            <form action="{{ route('videos.update',$video->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <strong>Nom :</strong>
                            <input type="text" name="name" value="{{ $video->name }}" class="form-control"
                                   placeholder="Name">
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <strong>Détail :</strong>
                            <textarea class="form-control" style="height:150px" name="detail"
                                      placeholder="Detail">{{ $video->detail }}</textarea>
                        </div>
                    </div>
                    <div class="col-xs-6 col-sm-6 col-md-6"
                         style="display: flex; flex-direction: column; align-items: center">
                        <div class="form-group">
                            <strong>Video :</strong>
                            <a href="{{$video->path}}" target="_blank">
                                <video controls width="550px" controlsList="nodownload">
                                    <source src="{{$video->path}}" type="video/mp4">
                                    <source src="{{$video->path}}" type=video/webm>
                                </video>
                            </a>
                        </div>
                    </div>
                    <div class="col-xs-6 col-sm-6 col-md-6"
                         style="display: flex; flex-direction: column; align-items: center">
                        <div class="form-group">
                            <strong>Image vidéo :</strong>
                            <a href="{{$video->pathimage}}" target="_blank">
                                <img src="{{$video->pathimage}}" style="max-height: 200px">
                            </a>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                        <x-button type="submit" class="btn btn-success" style="color: white">Mettre à jour</x-button>
                    </div>
                </div>

            </form>
            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                <form action="{{ route('videos.destroy',$video->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" class="btn btn-danger" style="color: white">Supprimer</x-button>
                </form>
            @endif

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
