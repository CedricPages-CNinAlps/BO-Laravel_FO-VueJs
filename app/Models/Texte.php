<?php

namespace App\Models;

use App\Models\Concerns\Historise;
use Illuminate\Database\Eloquent\Model;

/** Un texte de page modifié dans le BO (clé de config/textes.php). Absent = texte d'origine. */
class Texte extends Model
{
    use Historise;

    protected $fillable = ['cle', 'valeur'];
}
