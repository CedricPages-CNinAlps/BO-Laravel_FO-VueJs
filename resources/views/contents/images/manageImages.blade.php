<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des images du site') }}
        </h2>
    </x-slot>

    <section class="container text-center">

        <p class="intro text-justify">Interface permettant la gestion des images, ajouter, éditer ou
            supprimer.</p>

        @if(Auth::user()->role !== env('USER_READER'))
            <a class="btn btn-success add" role="button" type="button" href="{{ route('pictures.create') }}">Nouvelle
                image</a>
            <a class="btn btn-warning" role="button" type="button" href="https://compressjpeg.com/">Outil de compression
                d'image</a>
        @endif

        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                <p>{{ $message }}</p>
            </div>
        @endif

        <div class="table-manage">

            {{ Form::open(['method' => 'get', 'id' => 'formSearch']) }}
            {{ Form::close() }}

            {{ Form::select('queryDirectory', $directories, (isset($query) && isset($query['queryDirectory']) ? $query['queryDirectory'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Choisir le dossier de recherche ___' ]) }}
            {{ Form::text('queryName', (isset($query) && isset($query['queryName']) ? $query['queryName'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Nom image' ]) }}
            {{ Form::text('queryDetail', (isset($query) && isset($query['queryDetail']) ? $query['queryDetail'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Detail image' ]) }}

            {{ Form::button('<span data-feather="search">@svg('images/pictos/search.svg', '')</span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']) }}

            <a href="{{ route('pictures.index') }}" class="btn btn-outline-secondary btn-sm">
                <span data-feather="x">@svg('images/pictos/cancel.svg', '')</span>
            </a>

            <h4 class="py-3">Nombre total d'images : {{ $countPictures }}</h4>

            <table class="table table-light  table-striped table-hover table-sm align-middle" id="imageTable">
                <tr class="align-middle table-secondary text-center">
                    <th>ID</th>
                    @if(Auth::user()->role !== env('USER_READER'))
                        <th>EDITER</th>
                    @endif
                    @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role!== env('USER_EDITOR')))
                        <th>SUPPRIMER</th>
                    @endif
                    <th>Date d'import</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Details</th>
                </tr>
                @foreach ($pictures as $pic)
                    <tr>
                        <td>{{ $pic->id }}</td>
                        @if(Auth::user()->role !== env('USER_READER'))
                            <td>
                                <form action="{{ route('pictures.edit',$pic->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-lg">@svg('images/pictos/edit.svg', '')</button>
                                </form>
                            </td>
                        @endif
                        @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role!== env('USER_EDITOR')))
                            <td>
                                <form action="{{ route('pictures.destroy',$pic->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-lg">@svg('images/pictos/delete.svg', '')
                                    </button>
                                </form>
                            </td>
                        @endif
                        <td>{{ $pic->created_at }}</td>
                        <td>
                            <div>Lien : {{$pic->path}}</div>
                            <div><img src="{{$pic->path}}" width="100px"></div>
                        </td>
                        <td>{{ $pic->name }}</td>
                        <td>{{ $pic->detail }}</td>

                    </tr>
                @endforeach
            </table>

            @if(!empty($query))
                {!!$pictures->appends($query)->links()!!}
            @else
                {!! $pictures->links() !!}
            @endif

        </div>

    </section>

</x-app-layout>
