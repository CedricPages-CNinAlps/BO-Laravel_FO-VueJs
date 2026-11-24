{{-- D2 : contenu du formulaire « publier / dépublier » des listes du BO ; on = élément en ligne --}}
@props(['on'])
{{ method_field('PUT') }}
@csrf
@if($on)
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
