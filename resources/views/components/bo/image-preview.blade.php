{{-- D2 : aperçu de l'image choisie dans la liste #imgSelect (22 formulaires du BO) --}}
@props(['width' => '300px'])
<img id="imgChoozen" alt="Choisissez votre nouvelle image" src=""
     style="height: auto; width: {{ $width }} !important;"/>
<script @nonce>
    $(document).ready(function () {
        $("#imgSelect").change(function () {
            var src = $(this).val();
            $('#imgChoozen').attr('src', src);
        });
    });
</script>
