<?php

namespace App\Http\Controllers;

use App\Models\Picture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class PictureController extends Controller
{

    public function index(Request $request)
    {
        $query = $request->all();

        $pictures = Picture::orderBy('name','asc')
            ->when($request->queryDirectory, function ($query, $queryDirectory) {
                return $query->where('path', 'like', '%/'.$queryDirectory.'/%');
            })
            ->when($request->queryName, function ($query, $queryName) {
                return $query->where('name', 'like', '%'.$queryName.'%');
            })
            ->when($request->queryDetail, function ($query, $queryDetail) {
                return $query->where('detail', 'like', '%'.$queryDetail.'%');
            })
            ->paginate(5);

        $directoriesList = str_replace("public/assets/", "", Storage::directories('public/assets'));
        $directories = [];

        foreach ($directoriesList as $v){
            $directories[$v] = ucfirst($v);
            switch ($directories[$v]) {
                case 'Agencies':
                    $directories[$v] = 'Agences';
                    break;
                case 'Employees':
                    $directories[$v] = 'Employés';
                    break;
                case 'Networks':
                    $directories[$v] = 'Réseaux sociaux';
                    break;
                case 'Other':
                    $directories[$v] = 'Autres';
                    break;
                case 'Post-articles':
                    $directories[$v] = 'Images en-tête articles';
                    break;
                case 'Products':
                    $directories[$v] = 'Produits';
                    break;
                case 'Teams':
                    $directories[$v] = 'Equipes';
                    break;
            }
        }

        $countPictures = Picture::count();

        return view('contents.images.manageImages', compact('pictures', 'directories', 'query', 'countPictures'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
//        $directoriesList = Storage::directories('public/assets');
//        $directories = str_replace("public/assets/", "", $directoriesList);
        $directoriesList = str_replace("public/assets/", "", Storage::directories('public/assets'));
        $directories = [];

        foreach ($directoriesList as $v){
            $directories[$v] = ucfirst($v);
            switch ($directories[$v]) {
                case 'Agencies':
                    $directories[$v] = 'Agences';
                    break;
                case 'Employees':
                    $directories[$v] = 'Employés';
                    break;
                case 'Networks':
                    $directories[$v] = 'Réseaux sociaux';
                    break;
                case 'Other':
                    $directories[$v] = 'Autres';
                    break;
                case 'Post-articles':
                    $directories[$v] = 'Images en-tête articles';
                    break;
                case 'Products':
                    $directories[$v] = 'Produits';
                    break;
                case 'Teams':
                    $directories[$v] = 'Equipes';
                    break;
            }
        }
        return view('contents.images.addImage', ['directories' => $directories]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'detail' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $input = $request->all();
        $directory = str_replace("public/assets/", "", $input['folder']);

        if ($request->has('image')) {
            $image = $request->file('image');

            $destinationPath = 'images/import/' . $directory;

            $profileImage = date('YmdHis') . "." . $image->getClientOriginalExtension();
//            $originalName = $imageSave->getClientOriginalName();

            $image->move($destinationPath, $profileImage);

            $image = new Picture();
            $image->name = $input['name'];
            $image->detail = $input['detail'];
            $image->image = $profileImage;
            $image->path = "/"."$destinationPath" . "/" . "$profileImage";
            $image->save();
        }

        return redirect()->route('pictures.index')
            ->with('success', 'Image créée avec succès');

    }

//    public function show(Picture $picture)
//    {
//        return view('contents.images.show', compact('picture'));
//    }

    public function edit(Picture $picture)
    {
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);

        return view('contents.images.editImage', compact('picture'), ['directories' => $directories]);
    }

    public function update(Request $request, Picture $picture)
    {
        $request->validate([
            'name' => 'required',
            'detail' => 'required'
        ]);

        $input = $request->all();

        if ($request->has('image')) {
            $image = $request->file('image');
            $input['image'] = "$image";
        } else {
            unset($input['image']);
        }

        $picture->update($input);

        return redirect()->route('pictures.index')
            ->with('success', 'Image mise à jour avec succès');
    }

    public function destroy(Picture $picture)
    {
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "images/import/", $directoriesList);

        foreach ($directories as $directory) {
            $image_path = public_path("{$directory}/{$picture->image}");

            if (File::exists($image_path)) {
                File::delete($image_path);
            }

            $picture->delete();
        }

        return redirect()->route('pictures.index')
            ->with('success', 'Image supprimée avec succès');
    }
}
