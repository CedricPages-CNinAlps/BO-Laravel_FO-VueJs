<?php

namespace App\Models;

use App\Models\Concerns\Historise;
use App\Support\Visibility;
use App\Models\Concerns\HasVisibility;
use App\Concerns\AttachableConcern;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    use HasFactory, HasVisibility, Historise;
    use AttachableConcern;

    public $fillable = ['header_onglets_id','visibility', 'titre_h2', 'content', 'position'];

    public static function draft()
    {
        return self::firstOrCreate([
            'header_onglets_id' => 1,
            'visibility' => Visibility::OFF,
            'titre_h2' => null,
            'content' => '',
            'position' => 'top',
        ]);
    }

    public function scopeNotDraft($query)
    {
        return $query->whereNotNull('titre_h2');
    }
}
