<?php

namespace App\Models;

use App\Models\Concerns\Historise;
use App\Models\Concerns\HasVisibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory, HasVisibility, Historise;

    // N7 : `video`, `path` et `pathimage` ne sont écrits que par store()
    protected $fillable = [
        'name', 'detail'
    ];
}
