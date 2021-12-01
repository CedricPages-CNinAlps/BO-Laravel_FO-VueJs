<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des images du site') }}
        </h2>
    </x-slot>

    <section class="container text-center">

        <p class="intro text-justify">Interface permettant la gestion des images, ajouter, éditer ou
            supprimer.</p>

        <a class="btn btn-success add" role="button" type="button" href="{{ route('pictures.create') }}">Nouvelle image</a>

        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                <p>{{ $message }}</p>
            </div>
        @endif

{{--        <select name="folder" id="folder" class="up rounded-md shadow-md" required>--}}
{{--            <option value="">Choisir le dossier de rattachement .....</option>--}}
{{--            @foreach($directories as $directory)--}}
{{--                <option--}}
{{--                    value="{{$directory}}">{{ ucfirst($directory) }}</option>--}}
{{--            @endforeach--}}
{{--        </select>--}}

        <div class="table-manage">

{{--            <input type="text" id="myDirectory" onkeyup="selectDirectory()" placeholder="Search for directory...">--}}

            <table class="table table-bordered">
                <tr>
                    <th>ID</th>
                    <th>DELETE</th>
                    <th>EDIT</th>
                    <th>Date d'import</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Details</th>
                </tr>
                @foreach ($pictures as $pic)
                    <tr>
                        <td>{{ $pic->id }}</td>
                        <td>
                            <form action="{{ route('pictures.destroy',$pic->id) }}" method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-lg">@svg('images/pictos/delete.svg', '')</button>
                            </form>
                        </td>
                        <td>
                            <form action="{{ route('pictures.edit',$pic->id) }}">

                                @csrf

                                <button type="submit" class="btn btn-lg">@svg('images/pictos/edit.svg', '')</button>
                            </form>
                        </td>
{{--                        <td>{{ ++$i }}<br>{{ $pic->created_at }}</td>--}}
                        <td>{{ $pic->created_at }}</td>
                        <td>
                            <div>Lien : {{$pic->path}}</div>
                            <div><img src="{{$pic->path}}" width="100px"></div>
{{--                            <div><img src="/images/import/{{ $pic->image }}" width="100px"></div>--}}
                        </td>
                        <td>{{ $pic->name }}</td>
                        <td>{{ $pic->detail }}</td>

                    </tr>
                @endforeach
            </table>

            {!! $pictures->links() !!}

        </div>

    </section>

</x-app-layout>
