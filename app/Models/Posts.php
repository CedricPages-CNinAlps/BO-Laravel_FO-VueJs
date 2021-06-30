<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Posts extends Model
{
    use HasFactory;

    public $fillable = ['name', 'content'];

    public function attachments () {
        return $this->morphMany(Attachments::class, 'attachable');
    }
}
