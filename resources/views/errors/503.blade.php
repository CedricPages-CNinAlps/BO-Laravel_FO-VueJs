{{-- Page publique du mode maintenance (BO › Réglages généraux, ou php artisan down) : remplace la page 503 brute de Laravel.
     Autonome (styles en ligne, aucun script) : elle doit s'afficher même si la compilation ou la base sont indisponibles. --}}
@php($agences = rescue(fn () => \App\Support\PagePublique::agences(), collect(), false))
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Groupe MO - Site en maintenance</title>
    <link rel="icon" href="{{ asset('Cedevium_CS_Logotype.ico') }}" type="image/x-icon">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px;
               font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; color: #fff; background: #15132e; }
        main { max-width: 640px; text-align: center; }
        .marque { font-size: .8rem; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; color: #00b36c; }
        h1 { font-size: clamp(1.8rem, 5vw, 2.6rem); line-height: 1.15; margin: .5rem 0 1rem; }
        p { font-size: 1.1rem; line-height: 1.6; color: #d6e2ea; margin: 0 0 1rem; }
        ul { list-style: none; padding: 0; margin: 2rem 0 0; display: flex; flex-wrap: wrap; gap: 16px; justify-content: center; }
        li { background: rgba(255, 255, 255, .08); border: 1px solid rgba(255, 255, 255, .18); border-radius: 12px; padding: 14px 20px; min-width: 220px; }
        li strong { display: block; font-size: 1.05rem; }
        li span { display: block; color: #d6e2ea; font-size: .95rem; margin: 2px 0 6px; }
        a { color: #fff; font-weight: 600; }
    </style>
</head>
<body>
<main>
    <div class="marque">Groupe MO</div>
    <h1>Site en maintenance,<br>nous serons bientôt de retour</h1>
    <p>Nous améliorons notre site et revenons dans quelques instants.<br>Nos agences restent ouvertes et joignables pendant ce temps.</p>
    @if ($agences->isNotEmpty())
        <ul>
            @foreach ($agences as $agence)
                <li>
                    <strong>{{ $agence->name }}</strong>
                    <span>{{ $agence->address }}, {{ $agence->postal_code }} {{ $agence->city }}</span>
                    @if ($agence->phone)
                        <a href="tel:{{ preg_replace('/\s+/', '', $agence->phone) }}">{{ $agence->phone }}</a>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</main>
</body>
</html>
