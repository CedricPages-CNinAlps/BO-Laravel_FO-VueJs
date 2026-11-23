<?php

namespace App\Http\Controllers;

use App\Support\ImportFolders;
use App\Models\Image;
use App\Repositories\ImageRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ImageController extends Controller
{
    protected $repository;

    public function __construct(ImageRepository $repository)
    {
        $this->repository = $repository;
    }

    public function create()
    {
        $directories = ImportFolders::all();

        return view('contents.images.addImage', ['directories' => $directories]);
    }

    public function destroy($id)
    {
        $deleteImage = Image::findOrFail($id);
        $directories = ImportFolders::all();

        foreach ($directories as $directory) {
            $directory_folder = str_replace('public', 'storage', $directory);
            $image_path       = public_path("{$directory_folder}/{$deleteImage->name}");

            if (File::exists($image_path)) {
                File::delete($image_path);
            }

            $deleteImage->delete();
        }

        return redirect()->route('images-manage');
    }

    public function manageImages()
    {
        $images      = Image::all();
        $directories = ImportFolders::all();

        return view('contents.images.manageImages', ['images' => $images, 'directories' => $directories]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2000',
        ]);
        $this->repository->store($request);

        return redirect()->route('images-manage');
    }
}
