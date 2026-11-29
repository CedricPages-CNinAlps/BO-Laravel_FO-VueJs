<?php

namespace App\Models;

use App\Models\Concerns\Historise;
use Illuminate\Database\Eloquent\Model;

/** Titre et description Google d'une page fixe, modifiés dans le BO (Refonte-BO, B4). */
class SeoPage extends Model
{
    use Historise;

    protected $fillable = ['chemin', 'titre', 'description'];
}
