<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;
use App\Repositories\ImageRepository;
use Illuminate\Support\Facades\File;


class ImageController extends Controller
{
    protected $repository;
    public function __construct(ImageRepository $repository)
    {
        $this->repository = $repository;
    }

    public function manageImages()
    {
        $images = Image::all();
        return view('contents.images.manageImages', ['images' => $images]);
    }

    public function create()
    {
        return view('contents.images.addImage');
    }


    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2000',
        ]);
        $this->repository->store($request);
        return redirect()->route('images-manage');
    }


    public function update(Request $request, $id)
    {
        //
    }


    public function destroy($id)
    {
        $deleteImage = Image::findOrFail($id);

        $image_path = public_path("storage/assets/{$deleteImage->name}");

        if (File::exists($image_path)) {
            File::delete($image_path);
        }

        $deleteImage->delete();
        return redirect()->route('images-manage');
    }
}
