<?php

namespace App\Models;

use App\Models\Concerns\Historise;
use App\Models\Concerns\HasVisibility;
use App\Concerns\AttachableConcern;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory, HasVisibility, Historise;
    use AttachableConcern;

    public $fillable = ['name', 'description'];

    public static function draft()
    {
        return self::firstOrCreate([
//            'name' => '',
//            'description' => '',
//            'img' => '',
//            'alt' => '',
        ]);
    }

    public function scopeNotDraft($query)
    {
        return $query->whereNotNull('name');
    }
}
