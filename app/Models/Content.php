<?php

namespace App\Models;

use App\Concerns\AttachableConcern;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    use HasFactory;
    use AttachableConcern;

    public $fillable = ['titre_h2', 'content'];

    public static function draft()
    {
        return self::firstOrNew(['titre_h2' => null], ['content' => '']);
    }

    public function scopeNotDraft($query)
    {
        return $query->whereNotNull('titre_h2');
    }
}
