<?php

// B4 : messages en français pour les règles utilisées dans le projet. Les autres retombent sur lang/en (fallback_locale).
return [
    'between'   => [
        'numeric' => 'Le champ :attribute doit être compris entre :min et :max.',
        'file'    => 'Le fichier :attribute doit peser entre :min et :max Ko.',
        'string'  => 'Le champ :attribute doit contenir entre :min et :max caractères.',
    ],
    'confirmed' => 'La confirmation du champ :attribute ne correspond pas.',
    'email'     => 'Le champ :attribute doit être une adresse e-mail valide.',
    'exists'    => 'La valeur choisie pour :attribute n\'existe pas.',
    'file'      => 'Le champ :attribute doit être un fichier.',
    'image'     => 'Le champ :attribute doit être une image.',
    'in'        => 'La valeur du champ :attribute n\'est pas autorisée.',
    'integer'   => 'Le champ :attribute doit être un nombre entier.',
    'max'       => [
        'numeric' => 'Le champ :attribute ne doit pas dépasser :max.',
        'file'    => 'Le fichier :attribute ne doit pas dépasser :max Ko.',
        'string'  => 'Le champ :attribute ne doit pas dépasser :max caractères.',
    ],
    'mimes'     => 'Le fichier :attribute doit être de type : :values.',
    'mimetypes' => 'Le fichier :attribute doit être de type : :values.',
    'min'       => [
        'numeric' => 'Le champ :attribute doit être au moins égal à :min.',
        'file'    => 'Le fichier :attribute doit peser au moins :min Ko.',
        'string'  => 'Le champ :attribute doit contenir au moins :min caractères.',
    ],
    'not_regex' => 'Le format du champ :attribute n\'est pas valide.',
    'numeric'   => 'Le champ :attribute doit être un nombre.',
    'regex'     => 'Le format du champ :attribute n\'est pas valide.',
    'required'  => 'Le champ :attribute est obligatoire.',
    'string'    => 'Le champ :attribute doit être un texte.',
    'unique'    => 'Cette valeur de :attribute est déjà utilisée.',

    'attributes' => [
        'name' => 'nom', 'title' => 'titre', 'description' => 'description', 'abstract' => 'résumé',
        'content' => 'contenu', 'img' => 'image', 'alt' => 'texte alternatif', 'src' => 'image',
        'brand' => 'marque', 'price' => 'prix', 'rating' => 'note', 'priority' => 'priorité',
        'first_name' => 'prénom', 'last_name' => 'nom', 'function' => 'fonction', 'teams_id' => 'équipe',
        'header_onglets_id' => 'onglet', 'footers_id' => 'bloc du footer', 'position' => 'position',
        'titre_h2' => 'titre', 'onglet' => 'onglet', 'route' => 'route', 'icon' => 'icône',
        'localisation' => 'localisation', 'latitude' => 'latitude', 'longitude' => 'longitude',
        'address' => 'adresse', 'postal_code' => 'code postal', 'city' => 'ville', 'country' => 'pays',
        'phone' => 'téléphone', 'mail' => 'e-mail', 'email' => 'e-mail', 'logo' => 'logo',
        'agency' => 'agence', 'item' => 'élément', 'affirmation' => 'objet', 'limitvalue' => 'nombre',
        'visibility' => 'visibilité', 'category' => 'catégorie', 'folder' => 'dossier', 'image' => 'image',
        'file' => 'fichier', 'message' => 'message', 'role' => 'rôle',
    ],
];
