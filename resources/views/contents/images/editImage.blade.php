<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un contenu') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
            <a class="comeback btn btn-primary" role="button" type="button" href="{{ route('pictures.index') }}"
               style="margin-bottom: 40px">Retour à la synthèse</a>

            <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Image édition</h1>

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

            <form action="{{ route('pictures.update',$picture->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <strong>Nom :</strong>
                            <input type="text" name="name" value="{{ $picture->name }}" class="form-control"
                                   placeholder="Name">
                        </div>
                    </div>
                    <div class="col-xs-6 col-sm-6 col-md-6">
                        <div class="form-group">
                            <strong>Détail :</strong>
                            <textarea class="form-control" style="height:150px" name="detail"
                                      placeholder="Detail">{{ $picture->detail }}</textarea>
                        </div>
                    </div>
                    <div class="col-xs-6 col-sm-6 col-md-6">
                        <div class="form-group">
                            <strong>Image :</strong>
                            {{--                        <input type="file" name="image" class="form-control" placeholder="image">--}}
                            <img src="{{ $picture->path }}" width="300px">
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                        <x-button type="submit" class="btn btn-success" style="color: white">Mettre à jour</x-button>
                    </div>
                </div>

            </form>
            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                <form action="{{ route('pictures.destroy',$picture->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" class="btn btn-danger" style="color: white">Supprimer</x-button>
                </form>
            @endif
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
