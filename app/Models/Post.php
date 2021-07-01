<?php

namespace App\Models;

use App\Concerns\AttachableConcern;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    use AttachableConcern;

    public $fillable = ['name', 'content'];

    public static function draft() {
        return self::firstOrCreate(['name' => null], ['content' => '']);
    }

    public function scopeNotDraft($query) {
        return $query->whereNotNull('name');
    }

}
