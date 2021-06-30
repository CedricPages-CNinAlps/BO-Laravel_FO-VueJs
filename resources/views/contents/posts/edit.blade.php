<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editer les informations d\'un article') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

        <a class="comeback btn btn-primary" role="button" type="button" href="/bo-groupe-mo/posts/manage"
           style="margin-bottom: 40px">Retour à la synthèse</a>

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Editer l'article {{ $postEdit->name }}</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('posts.update', ['id' => $postEdit->id]) }}" method="post">
            <input type="hidden" name="_method" value="put">
            {{ csrf_field() }}
            <div class="form-group">
                <input type="text" class="form-control" name="name" value="{{ $postEdit->name }}">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="abstract" value="{{ $postEdit->abstract }}">
            </div>
            <div class="form-group">
                <textarea data-id="{{ $postEdit->id }}" data-type="{{ get_class($postEdit) }}"
                          data-url="{{ route('attachments.store') }}" name="content" id="editor"
                          class="form-control">{{ $postEdit->content }}</textarea>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="img" value="{{ $postEdit->img }}">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="alt" value="{{ $postEdit->alt }}">
            </div>
            <button class="btn btn-primary">Envoyer</button>
        </form>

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

