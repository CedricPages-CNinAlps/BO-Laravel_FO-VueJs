<?php

namespace App\Models;

use App\Models\Concerns\HasVisibility;
use App\Concerns\AttachableConcern;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use AttachableConcern, HasVisibility;
    use HasFactory;

    public $fillable = ['name', 'content'];

    public static function draft()
    {
        return self::firstOrNew(['name' => null], ['content' => '']);
    }

    public function scopeNotDraft($query)
    {
        return $query->whereNotNull('name');
    }
}
