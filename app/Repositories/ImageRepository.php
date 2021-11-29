<?php

namespace App\Repositories;

use App\Models\Image;
use App\Models\Picture;
use Intervention\Image\Facades\{Image as InterventionImage};

class ImageRepository
{
    public function store($request)
    {
        // Save image
        // $path = basename ($request->image->getClientOriginalName('public/assets')->store());
        $file         = $request->image;
        $folder       = $request->folder;
        $originalName = $file->getClientOriginalName();
        $pathImage    = '/'.str_replace('public', 'storage', $request->folder).'/'.$originalName;
        $path         = $file->storeAs($folder, $originalName);

        // Save in base
        $image       = new Image();
        $image->name = $originalName;
        $image->path = $pathImage;
        $image->save();
    }

    public function storeBis($request)
    {
        // Save image
        $file         = $request->image;
        $folder       = $request->folder;
        $originalName = $file->getClientOriginalName();
        $pathImage    = '/'.$request->folder.'/'.$originalName;
        $path         = $file->storeAs($folder, $originalName);

        // Save in base
        $image       = new Picture();
        $image->name = $originalName;
        $image->path = $pathImage;
        $image->save();
    }
}
