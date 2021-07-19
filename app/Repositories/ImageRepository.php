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
        $folder = $request->folder;
        $originalName = $file->getClientOriginalName();
        $path = $file->storeAs($folder, $originalName);

        // Save in base
        $image = new Image;
        $image->name = $originalName;
        $image->path = $path;
        $image->save();
    }

}
