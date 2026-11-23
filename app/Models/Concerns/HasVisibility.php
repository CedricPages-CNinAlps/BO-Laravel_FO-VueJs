<?php

namespace App\Models\Concerns;

use App\Support\Visibility;
use Illuminate\Database\Eloquent\Builder;

/**
 * D3 : modèles qui ont une colonne `visibility`. `Modele::visible()` = seulement les éléments en ligne.
 */
trait HasVisibility
{
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('visibility'), Visibility::ON);
    }

    public function isVisible(): bool
    {
        return $this->visibility === Visibility::ON;
    }
}
