<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter une image au dossier') }}
        </h2>
    </x-slot>

    <!-- Espace code -->
    <section class="container text-center">

{{--        <a class="comeback btn btn-primary ml-3" role="button" type="button" href="/bo-groupe-mo/jumbotron/manage"--}}
{{--           style="margin-bottom: 40px">Retour à la synthèse</a>--}}

        <h1 class="font-bold text-xl text-gray-800 leading-tight mb-3">Nouvelle image</h1>

        <form method="POST" action="{{ route('image.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group{{ $errors->has('image') ? ' is-invalid' : '' }}">
                <div class="custom-file">
                    <input type="file" id="image" name="image"
                           class="{{ $errors->has('image') ? ' is-invalid ' : '' }}custom-file-input" required>
                    <label class="custom-file-label" for="image"></label>
                    @if ($errors->has('image'))
                        <div class="invalid-feedback">
                            {{ $errors->first('image') }}
                        </div>
                    @endif
                </div>
                <br>
            </div>
            <div class="form-group flex justify-content-center">
                <img id="preview" class="img-fluid" src="#" alt="">
            </div>

            <hr class="my-5">

            <p class="validation"><strong>Pour confirmer l'ajout d'une image, cliquez sur "Ajouter".</strong></p>
            <x-button class="ml-3 btn-success">
                {{ __('Ajouter') }}
            </x-button>
        </form>

        <script>
            $(() => {
                $('input[type="file"]').on('change', (e) => {
                    let that = e.currentTarget
                    if (that.files && that.files[0]) {
                        $(that).next('.custom-file-label').html(that.files[0].name)
                        let reader = new FileReader()
                        reader.onload = (e) => {
                            $('#preview').attr('src', e.target.result)
                        }
                        reader.readAsDataURL(that.files[0])
                    }
                })
            })
        </script>

    </section>

</x-app-layout>
