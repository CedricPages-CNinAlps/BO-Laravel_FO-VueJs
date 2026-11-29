<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Redirection 301 d'une ancienne adresse du site (Refonte-BO, B5). */
class Redirection extends Model
{
    protected $fillable = ['source', 'cible'];

    protected $casts = ['derniere_utilisation' => 'datetime'];
}
