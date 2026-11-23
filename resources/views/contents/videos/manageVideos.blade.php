<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des videos du site') }}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.rh'))

            <p class="intro text-justify">Interface permettant la gestion des videos, ajouter, éditer ou
                supprimer.</p>

            @if(Auth::user()->role !== config('groupemo.roles.reader'))
                <a class="btn btn-success add" role="button" type="button" href="{{ route('videos.create') }}">Nouvelle
                    video</a>

                @if ($message = Session::get('success'))
                    <div class="alert alert-success">
                        <p>{{ $message }}</p>
                    </div>
                @endif
            @endif

            <div class="table-manage">

                {{ Form::open(['method' => 'get', 'id' => 'formSearch']) }}
                {{ Form::close() }}

                {{ Form::select('queryVisibility', $optionVisibility, (isset($query['queryVisibility']) ? $query['queryVisibility'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Visibilité sur le site ___' ]) }}
                {{ Form::text('queryName', (isset($query) && isset($query['queryName']) ? $query['queryName'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Nom video' ]) }}
                {{ Form::text('queryDetail', (isset($query) && isset($query['queryDetail']) ? $query['queryDetail'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Detail video' ]) }}

                {{ Form::button('<span data-feather="search">@svg('images/pictos/search.svg', '')</span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']) }}

                <a href="{{ route('videos.index') }}" class="btn btn-outline-secondary btn-sm">
                    <span data-feather="x">@svg('images/pictos/cancel.svg', '')</span>
                </a>

                <h4 class="py-3">Nombre total de videos : {{ $countVideos }}</h4>

                <table class="table table-light  table-striped table-bordered table-hover table-sm align-middle"
                       id="videoTable">
                    <tr class="align-middle table-secondary text-center">
                        <th>ID</th>
                        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                            <th>EDITER</th>
                        @endif
                        @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                            <th>SUPPRIMER</th>
                        @endif
                        <th>En ligne</th>
                        <th>Date d'import</th>
                        <th>video</th>
                        <th>Name</th>
                        <th>Details</th>
                        <th>Image vidéo</th>
                    </tr>
                    @foreach ($videos as $video)
                        <tr>
                            <td>{{ $video->id }}</td>
                            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                <td>
                                    <form action="{{ route('videos.edit',$video->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-lg">@svg('images/pictos/edit.svg', '')
                                        </button>
                                    </form>
                                </td>
                            @endif
                            @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                <td>
                                    <form action="{{ route('videos.destroy',$video->id) }}" method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-lg">@svg('images/pictos/delete.svg', '')
                                        </button>
                                    </form>
                                </td>
                            @endif
                            <td>
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <form class="manage-video"
                                          action="/bo-groupe-mo/videos/manage-update/{{$video->id}}"
                                          method="post"
                                          id="visibilityCheck"
                                    >
                                        @method('PUT')
                                        @csrf
                                        @if($video->visibility === 'on')
                                            <input type="hidden" name="visibility" value="null">
                                            <button class="btn btn-lg" type="submit">
                                                @svg('images/pictos/editWith.svg', '')
                                            </button>
                                        @else
                                            <input type="hidden" name="visibility" value="on">
                                            <button class="btn btn-lg" type="submit">
                                                @svg('images/pictos/unpublied.svg', '')
                                            </button>
                                        @endif
                                    </form>
                                @else
                                    @if($video->visibility === 'on')
                                        <p>
                                            @svg('images/pictos/editWith.svg', '')
                                        </p>
                                    @else
                                        <p>
                                            @svg('images/pictos/unpublied.svg', '')
                                        </p>
                                    @endif
                                @endif
                            </td>
                            <td>{{ $video->created_at }}</td>
                            <td align="center">
                                <a href="{{$video->path}}" target="_blank">
                                    <div>Lien : {{$video->path}}</div>
                                    <video controls width="150px" controlsList="nodownload">
                                        <source src="{{$video->path}}" type="video/mp4">
                                        <source src="{{$video->path}}" type=video/webm>
                                    </video>
                                </a>
                            </td>
                            <td>{{ $video->name }}</td>
                            <td width="400px" class="intro text-justify">{{ $video->detail }}</td>
                            <td align="center">
                                <a href="{{$video->pathimage}}" target="_blank">
                                    <div>Lien : {{$video->pathimage}}</div>
                                    <img src="{{$video->pathimage}}" style="max-height: 50px">
                                </a>
                            </td>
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
        @else
            <div class="row g-3">
                <div class="col-sm-12">
                    <a class="comeback btn btn-primary" role="button" type="button"
                       href="{{ route('dashboard') }}"
                       style="margin-bottom: 40px; color: white">Retour au dashboard</a>
                </div>

            </div>

            <h1 class="font-bold text-gray-800 leading-tight mb-3">Vous n'avez pas les droits d'accès à cette page</h1>
        @endif

    </section>

</x-app-layout>
