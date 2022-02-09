<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des videos du site') }}
        </h2>
    </x-slot>

    <section class="container text-center">

        <p class="intro text-justify">Interface permettant la gestion des videos, ajouter, éditer ou
            supprimer.</p>

        @if(Auth::user()->role !== env('USER_READER'))
            <a class="btn btn-success add" role="button" type="button" href="{{ route('videos.create') }}">Nouvelle
                video</a>
        @endif

        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                <p>{{ $message }}</p>
            </div>
        @endif

        <div class="table-manage">

            {{ Form::open(['method' => 'get', 'id' => 'formSearch']) }}
            {{ Form::close() }}

            {{ Form::text('queryName', (isset($query) && isset($query['queryName']) ? $query['queryName'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Nom video' ]) }}
            {{ Form::text('queryDetail', (isset($query) && isset($query['queryDetail']) ? $query['queryDetail'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Detail video' ]) }}

            {{ Form::button('<span data-feather="search">@svg('images/pictos/search.svg', '')</span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']) }}

            <a href="{{ route('videos.index') }}" class="btn btn-outline-secondary btn-sm">
                <span data-feather="x">@svg('images/pictos/cancel.svg', '')</span>
            </a>

            <h4 class="py-3">Nombre total de videos : {{ $countVideos }}</h4>

            <table class="table table-light  table-striped table-hover table-sm align-middle" id="videoTable">
                <tr class="align-middle table-secondary text-center">
                    <th>ID</th>
                    @if(Auth::user()->role !== env('USER_READER'))
                        <th>EDITER</th>
                    @endif
                    @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role!== env('USER_EDITOR')))
                        <th>SUPPRIMER</th>
                    @endif
                    <th>Date d'import</th>
                    <th>video</th>
                    <th>Name</th>
                    <th>Details</th>
                </tr>
                @foreach ($videos as $video)
                    <tr>
                        <td>{{ $video->id }}</td>
                        @if(Auth::user()->role !== env('USER_READER'))
                            <td>
                                <form action="{{ route('videos.edit',$video->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-lg">@svg('images/pictos/edit.svg', '')</button>
                                </form>
                            </td>
                        @endif
                        @if(Auth::user()->role !== env('USER_READER') && Auth::user()->role!== env('USER_EDITOR')))
                            <td>
                                <form action="{{ route('videos.destroy',$video->id) }}" method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-lg">@svg('images/pictos/delete.svg', '')
                                    </button>
                                </form>
                            </td>
                        @endif
                        <td>{{ $video->created_at }}</td>
                        <td>
                            <div>Lien : {{$video->path}}</div>
                            <video controls width="150px" controlsList="nodownload">
                                <source src="{{$video->path}}" type="video/mp4">
                                <source src="{{$video->path}}" type=video/webm>
                            </video>
                        </td>
                        <td>{{ $video->name }}</td>
                        <td>{{ $video->detail }}</td>

                    </tr>
                @endforeach
            </table>

            {{--            {!! videos->links() !!}--}}
            @if(!empty($query))
                {!! $videos->appends($query)->links()!!}
            @else
                {!! $videos->links() !!}
            @endif

        </div>

    </section>

</x-app-layout>
