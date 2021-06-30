<?php

namespace App\Models;

use GuzzleHttp\Psr7\UploadedFile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Attachment extends Model
{
    use HasFactory;

    public $guarded = [];

    public $appends = ['url'];

    public function attachable () {
        return $this->morphTo();
    }

    public function uploadFile(UploadedFile $file) {
        $file = $file->storePublicly('uploads', ['disk' => 'public']);
        $this->name = basename($file);
        return $this;
    }

    public function getUrlAttribute () {
        return Storage::disk('public')->url('/uploads/' . $this->name);
    }
}
