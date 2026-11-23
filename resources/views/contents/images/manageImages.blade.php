<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ __('Interface récapitulative des images du site') }}
        </h2>
    </x-slot>

    <section class="text-center boGroupe">
        @if(Auth::user()->role !== config('groupemo.roles.commerce') && Auth::user()->role !== config('groupemo.roles.reader'))

            <p class="intro text-justify">Interface permettant la gestion des images, ajouter, éditer ou
                supprimer.</p>

            @if(Auth::user()->role !== config('groupemo.roles.reader'))
                <a class="btn btn-success add" role="button" type="button" href="{{ route('pictures.create') }}">Nouvelle
                    image</a>
                {{--                    image (Max 1 Mo)</a>--}}
                {{--                <a class="btn btn-danger" role="button" type="button" href="resizeImage" style="font-weight: bold; font-size: large">!!! TEST !!!<br>!!! NE PAS UTILISER !!!</a>--}}
                {{--                <a class="btn btn-warning add" role="button" type="button" href="https://compressjpeg.com/" target="_blank">Outil de--}}
                {{--                    compression--}}
                {{--                    d'image (1)</a>--}}
                {{--                <a class="btn btn-warning add" role="button" type="button" href="https://www.websiteplanet.com/fr/webtools/imagecompressor/#:~:text=Le%20Compresseur%20PNG%2FJPG%20est,cela%20affecte%20%C3%A9galement%20la%20qualit%C3%A9." target="_blank">Outil de--}}
                {{--                    compression--}}
                {{--                    d'image (2)</a>--}}
                @if ($message = Session::get('success'))
                    <div class="alert alert-success" style="display: flex; flex-direction: column;align-items: center">
                        <strong>{{ $message }}</strong>
                        <br/>
                        {{ Session::get('informations') }}
                        <br/>
                        <br/>
                        <a title="Voir la photo" href="{{ Session::get('path') }}" target="_blank"><img
                                src="{{ Session::get('path') }}"/></a>
                    </div>
                @endif
            @endif

            <div class="table-manage">

                {{ Form::open(['method' => 'get', 'id' => 'formSearch']) }}
                {{ Form::close() }}

                {{ Form::select('queryVisibility', $optionVisibility, (isset($query['queryVisibility']) ? $query['queryVisibility'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Visibilité sur le site ___' ]) }}
                @if(Auth::user()->role !== config('groupemo.roles.rh'))
                    {{ Form::select('queryDirectory', $directories, (isset($query) && isset($query['queryDirectory']) ? $query['queryDirectory'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Choisir le dossier de recherche ___' ]) }}
                @endif
                {{ Form::text('queryName', (isset($query) && isset($query['queryName']) ? $query['queryName'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Nom image' ]) }}
                {{ Form::text('queryDetail', (isset($query) && isset($query['queryDetail']) ? $query['queryDetail'] : null), ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Detail image' ]) }}

                {{ Form::button('<span data-feather="search">@svg('images/pictos/search.svg', '')</span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']) }}

                <a href="{{ route('pictures.index') }}" class="btn btn-outline-secondary btn-sm">
                    <span data-feather="x">@svg('images/pictos/cancel.svg', '')</span>
                </a>

                @if(Auth::user()->role !== config('groupemo.roles.rh'))
                    <h4 class="py-3">Nombre total d'images : {{ $countPictures }}</h4>
                @else
                    <h4 class="py-3">Nombre total d'images : {{ $countRHPictures }}</h4>
                @endif

                <table class="table table-light  table-striped table-bordered table-hover table-sm align-middle"
                       id="imageTable">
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
                        <th>Image</th>
                        <th>Name</th>
                        <th>Details</th>
                    </tr>
                    @if(Auth::user()->role !== config('groupemo.roles.rh'))
                        @foreach ($pictures as $pic)
                            <tr>
                                <td>{{ $pic->id }}</td>
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <td>
                                        <form action="{{ route('pictures.edit',$pic->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-lg">@svg('images/pictos/edit.svg', '')
                                            </button>
                                        </form>
                                    </td>
                                @endif
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <td>
                                        <form action="{{ route('pictures.destroy',$pic->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-lg">@svg('images/pictos/delete.svg',
                                                '')
                                            </button>
                                        </form>
                                    </td>
                                @endif
                                <td>
                                    @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                        <form class="manage-image"
                                              action="/bo-groupe-mo/pictures/manage-update/{{$pic->id}}"
                                              method="post"
                                              id="visibilityCheck"
                                        >
                                            @method('PUT')
                                            @csrf
                                            @if($pic->visibility === 'on')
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
                                        @if($pic->visibility === 'on')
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
                                <td>{{ $pic->created_at }}</td>
                                <td align="center" width="400px">
                                    <div>Lien : <a href="{{$pic->path}}" target="_blank">{{$pic->path}}</a></div>
                                    <div><a href="{{$pic->path}}" target="_blank"><img src="{{$pic->path}}"
                                                                                       style="height: 100px !important"></a>
                                    </div>
                                </td>
                                <td>{{ $pic->name }}</td>
                                <td width="400px" class="intro text-justify">{{ $pic->detail }}</td>

                            </tr>
                        @endforeach
                    @else
                        @foreach($RHPictures as $pic)
                            <tr>
                                <td>{{ $pic->id }}</td>
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <td>
                                        <form action="{{ route('pictures.edit',$pic->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-lg">@svg('images/pictos/edit.svg', '')
                                            </button>
                                        </form>
                                    </td>
                                @endif
                                @if(Auth::user()->role !== config('groupemo.roles.reader') && Auth::user()->role !== config('groupemo.roles.editor') && Auth::user()->role !== config('groupemo.roles.commerce'))
                                    <td>
                                        <form action="{{ route('pictures.destroy',$pic->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-lg">@svg('images/pictos/delete.svg',
                                                '')
                                            </button>
                                        </form>
                                    </td>
                                @endif
                                <td align="center">
                                    <form class="manage-image"
                                          action="/bo-groupe-mo/pictures/manage-update/{{$pic->id}}"
                                          method="post"
                                          id="visibilityCheck"
                                    >
                                        @method('PUT')
                                        @csrf
                                        @if($pic->visibility === 'on')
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
                                </td>
                                <td>{{ $pic->created_at }}</td>
                                <td align="center" width="400px">
                                    <div>Lien : <a href="{{$pic->path}}" target="_blank">{{$pic->path}}</a></div>
                                    <div><a href="{{$pic->path}}" target="_blank"><img src="{{$pic->path}}"
                                                                                       style="height: 100px !important"></a>
                                    </div>
                                </td>
                                <td>{{ $pic->name }}</td>
                                <td width="400px" class="intro text-justify">{{ $pic->detail }}</td>
                            </tr>
                        @endforeach
                    @endif
                </table>

                @if(Auth::user()->role !== config('groupemo.roles.rh'))
                    @if(!empty($query))
                        {!!$pictures->appends($query)->links()!!}
                    @else
                        {!! $pictures->links() !!}
                    @endif
                @else
                    @if(!empty($query))
                        {!!$RHPictures->appends($query)->links()!!}
                    @else
                        {!! $RHPictures->links() !!}
                    @endif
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
