<?php

namespace App\Models;

use App\Models\Concerns\Historise;
use App\Models\Concerns\HasVisibility;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Job extends Model
{
    use HasFactory, HasVisibility, Historise;

    public const PERIODES = ['HOUR' => 'heure', 'MONTH' => 'mois', 'YEAR' => 'an'];

    protected $appends = ['adresse', 'salaire_chiffre'];

    protected $casts = ['date_limite' => 'date:Y-m-d', 'salaire_min' => 'integer', 'salaire_max' => 'integer'];

    /** R11 : page de l'offre (« nous-rejoindre/mo-280720233803 »), lue par le serveur, le sitemap et le site Vue */
    public function getAdresseAttribute(): string
    {
        return 'nous-rejoindre/' . Str::slug((string) $this->refoffer);
    }

    /** Offres dont la date limite n'est pas passée (le jour même compris) ou sans date limite */
    public function scopeEnCours(Builder $query): Builder
    {
        return $query->where(fn ($q) => $q->whereNull('date_limite')->orWhereDate('date_limite', '>=', today()));
    }

    /** Salaire chiffré lisible (« 2 100 – 2 400 € brut / mois »), ou null s'il n'est pas saisi */
    public function getSalaireChiffreAttribute(): ?string
    {
        if ($this->salaire_min === null) {
            return null;
        }
        $euros = fn (int $n) => number_format($n, 0, ',', ' ');
        $montant = $this->salaire_max && $this->salaire_max !== $this->salaire_min
            ? $euros($this->salaire_min) . ' – ' . $euros($this->salaire_max) : $euros($this->salaire_min);

        return "$montant € brut / " . (self::PERIODES[$this->salaire_periode] ?? 'mois');
    }
}
