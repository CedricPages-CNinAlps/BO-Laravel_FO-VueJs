<?php

namespace App\Models;

use App\Models\Concerns\Historise;
use Illuminate\Database\Eloquent\Model;

/** CGU, CGV… (Refonte-BO, B3). Le contenu est découpé en articles par ses titres <h2> sur le site. */
class PageLegale extends Model
{
    use Historise;

    protected $table = 'pages_legales';

    protected $fillable = ['titre', 'en_vigueur', 'contenu'];
}
