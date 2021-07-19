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
        // $path = basename ($request->image->getClientOriginalName('public/assets')->store());
        $file = $request->image;
        $originalName = $file->getClientOriginalName();
        $path = $file->storeAs('public/assets/other', $originalName);

        // Save in base
        $image = new Image;
        $image->name = $originalName;
        $image->path = $path;
        $image->save();
    }

}
