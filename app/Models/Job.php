<?php

namespace App\Models;

use App\Models\Concerns\Historise;
use App\Models\Concerns\HasVisibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Job extends Model
{
    use HasFactory, HasVisibility, Historise;

    protected $appends = ['adresse'];

    /** R11 : page de l'offre (« nous-rejoindre/mo-280720233803 »), lue par le serveur, le sitemap et le site Vue */
    public function getAdresseAttribute(): string
    {
        return 'nous-rejoindre/' . Str::slug((string) $this->refoffer);
    }
}
