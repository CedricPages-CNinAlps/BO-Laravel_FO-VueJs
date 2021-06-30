<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Interface récapitulative des données d\'Actualité') }}
        </h2>
    </x-slot>

    <section class="container text-center">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h2>Créer un article</h2>

    <form action="{{ route('posts.store') }}" method="post">
        {{ csrf_field() }}
        <div class="form-group">
            <input type="text" class="form-control" name="name" value="{{ $postAdd->name }}">
        </div>
        <div class="form-group">
            <textarea data-id="{{ $postAdd->id }}" data-type="{{ get_class($postAdd) }}" data-url="{{ route('attachments.store') }}" name="content" id="editor"class="form-control">{{ $postAdd->content }}</textarea>
        </div>
        <button class="btn btn-primary">Envoyer</button>
    </form>
@endsection

@if($editor == 'tinymce')
@section('js')
    <script src="//cloud.tinymce.com/stable/tinymce.min.js"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="/js/editor.js"></script>
@endsection
@elseif($editor == 'trumbowyg')
@section('js')
    <script src="/js/trumbowyg/trumbowyg.min.js"></script>
    <script src="/js/trumbowyg/plugins/upload/trumbowyg.upload.min.js"></script>
    <script src="/js/editor.js"></script>
@endsection

@section('head')
    <link rel="stylesheet" href="/js/trumbowyg/ui/trumbowyg.min.css">
@endsection

@elseif($editor == 'alloy')
@section('js')
    <script src="/js/alloy/alloy-editor-all.js"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="/js/editor.js"></script>
@endsection

@section('head')
    <link rel="stylesheet" href="/js/alloy/assets/alloy-editor-atlas-min.css">
@endsection
@endif

    </section>

</x-app-layout>
