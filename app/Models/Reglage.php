<?php

namespace App\Models;

use App\Models\Concerns\Historise;
use Illuminate\Database\Eloquent\Model;

/** Réglage saisi dans le BO (clé de config/reglages.php = clé de configuration remplacée). */
class Reglage extends Model
{
    use Historise;

    protected $fillable = ['cle', 'valeur'];
}
