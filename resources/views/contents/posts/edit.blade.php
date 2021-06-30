@extends('application')

@section('content')
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <h2>Editer l'article {{ $post->name }}</h2>

    <form action="{{ route('posts.update', ['id' => $post->id]) }}" method="post">
        <input type="hidden" name="_method" value="put">
        {{ csrf_field() }}
        <div class="form-group">
            <input type="text" class="form-control" name="name" value="{{ $post->name }}">
        </div>
        <div class="form-group">
            <textarea data-id="{{ $post->id }}" data-type="{{ get_class($post) }}" data-url="{{ route('attachments.store') }}" name="content" id="editor"class="form-control">{{ $post->content }}</textarea>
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