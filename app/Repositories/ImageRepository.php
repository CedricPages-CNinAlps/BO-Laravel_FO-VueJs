<?php

namespace App\Repositories;

use App\Models\Image;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\{Image as InterventionImage};

class ImageRepository
{
    public function store($request)
    {
        // Save image
        $path = basename ($request->image->store('public/assets'));

        // Save in base
        $image = new Image;
        $image->name = $path;
        $image->save();
    }

}
