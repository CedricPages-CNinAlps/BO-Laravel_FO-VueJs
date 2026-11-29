<?php

namespace App\Models;

use App\Models\Concerns\Historise;
use App\Models\Concerns\HasVisibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Picture extends Model
{
    use HasFactory, HasVisibility, Historise;

    // N4 : `detail` (le formulaire d'édition l'envoie) ; `image` et `path` ne sont écrits que par store()
    protected $fillable = [
        'name', 'detail'
    ];

    /**
     * P2 : images proposées par un formulaire du BO, au lieu de toute la médiathèque.
     * Seulement les dossiers que le formulaire affiche, plus les images déjà choisies (pour afficher leur nom).
     */
    public function scopeForPicker($query, array $folders, array $current = [])
    {
        return $query->select('name', 'path')->where(function ($query) use ($folders, $current) {
            foreach ($folders as $folder) {
                $query->orWhere('path', 'like', "%{$folder}%"); // même test que str_contains() dans les vues
            }
            $query->orWhereIn('path', array_filter($current));
        });
    }
}
