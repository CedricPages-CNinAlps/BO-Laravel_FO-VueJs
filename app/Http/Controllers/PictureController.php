<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Picture;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class PictureController extends Controller
{

    public function index(Request $request)
    {
        $query = $request->all();

        $pictures = Picture::orderBy('created_at', 'desc')->orderBy('id', 'asc')
            ->when($request->queryDirectory, function ($query, $queryDirectory) {
                return $query->where('path', 'like', '%/' . $queryDirectory . '/%');
            })
            ->when($request->queryName, function ($query, $queryName) {
                return $query->where('name', 'like', '%' . $queryName . '%');
            })
            ->when($request->queryDetail, function ($query, $queryDetail) {
                return $query->where('detail', 'like', '%' . $queryDetail . '%');
            })
            ->when($request->queryVisibility, function ($query, $queryVisibility) {
                return $query->where('visibility', 'like', '%' . $queryVisibility . '%');
            })
            ->paginate(20);

        $RHPictures = Picture::orderBy('created_at', 'desc')->orderBy('id', 'asc')
            ->where('path', 'like', '%teams%')->orWhere('path', 'like', '%employees%')
            ->when($request->queryName, function ($query, $queryName) {
                return $query->where('name', 'like', '%' . $queryName . '%');
            })
            ->when($request->queryDetail, function ($query, $queryDetail) {
                return $query->where('detail', 'like', '%' . $queryDetail . '%');
            })
            ->paginate(20);

        $directoriesList = str_replace("public/assets/", "", Storage::directories('public/assets'));
        $directories = [];

        foreach ($directoriesList as $v) {
            $directories[$v] = ucfirst($v);
            switch ($directories[$v]) {
                case 'Activities':
                    $directories[$v] = 'Activités';
                    break;
                case 'Agencies':
                    $directories[$v] = 'Agences';
                    break;
                case 'Brands':
                    $directories[$v] = 'Marques';
                    break;
                case 'Employees':
                    $directories[$v] = 'Employés';
                    break;
                case 'Jumbotrons':
                    $directories[$v] = 'Jumbotron, en-tête site';
                    break;
                case 'Logos':
                    $directories[$v] = 'Logos';
                    break;
                case 'Networks':
                    $directories[$v] = 'Réseaux sociaux';
                    break;
                case 'Other':
                    $directories[$v] = 'Autres';
                    break;
                case 'Pillars':
                    $directories[$v] = 'Piliers';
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
                case 'Qrcode':
                    $directories[$v] = 'QR-Codes';
                    break;
            }
        }

        $countPictures = Picture::count();
        $countRHPictures = Picture::where('path', 'like', '%teams%')->orWhere('path', 'like', '%employees%')->count();
        $optionVisibilityList = ['on','null'];
        $optionVisibility = [];

        foreach ($optionVisibilityList as $v) {
            switch ($v) {
                case 'on':
                    $optionVisibility[$v] = 'En ligne';
                    break;
                case 'null':
                    $optionVisibility[$v] = 'Hors ligne';
                    break;
            }
        }

        return view('contents.images.manageImages', compact('pictures','RHPictures', 'directories', 'query', 'countPictures', 'countRHPictures', 'optionVisibility'))
            ->with('i', (request()->input('page', 1) - 1) * 20);
    }

    public function create()
    {
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);

        return view('contents.images.addImage', compact('directories'));
//        return view('contents.images.resizeImage', compact('directories'));
    }

//    public function store(Request $request)
//    {
//        $request->validate([
//            'name' => 'required',
//            'detail' => 'required',
//            'image' => 'required|image|mimes:jpeg,png,jpg,svg,bmp,webp|max:1048',
//        ]);
//
//        $input = $request->all();
//        $directory = str_replace("public/assets/", "", $input['folder']);
//
//        if ($request->has('image')) {
//            $image = $request->file('image');
//            $destinationPath = 'images/import/' . $directory;
//
//            $profileImage = date('YmdHis') . "." . $image->getClientOriginalExtension();
////            $profileImage = date('YmdHis') . "." . $image->getClientOriginalExtension();
////            $originalName = $imageSave->getClientOriginalName();
//
//            $image->move($destinationPath, $profileImage);
//
//            $image = new Picture();
//            $image->name = $input['name'];
//            $image->detail = $input['detail'];
//            $image->image = $profileImage;
//            $image->path = "/" . "$destinationPath" . "/" . "$profileImage";
//            $image->save();
//
//            if ($directory === 'brands' && !Brand::where('name', $input['name'])->exists()) {
//                $newBrand = new Brand();
//                $newBrand->name = $request->input('name');
//                $newBrand->urlBrand = $this->Url_Rewriting($newBrand->name);
//                $newBrand->description = $request->input('detail');
//                $newBrand->src = "/" . "$destinationPath" . "/" . "$profileImage";
//                $newBrand->alt = $request->input('detail');
//                $newBrand->save();
//            }
//        }
//
//        return redirect()->route('pictures.index')
//            ->with('success', 'Image créée avec succès');
//
//    }

//    public function resizeImage()
//    {
//        $directoriesList = Storage::directories('public/assets');
//        $directories = str_replace("public/assets/", "", $directoriesList);
//        return view('contents.images.resizeImage', compact('directories'));
//    }

//    public function resizeImagePost(Request $request)
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,svg,webp|max:8192',
            // Nom de dossier simple (lettres, chiffres, espace, virgule, - et _) : empêche d'écrire hors de images/import (../).
            'folder' => ['required', 'string', 'regex:/^[\pL\pN ,_-]+$/u'],
        ]);

        $input = $request->all();
        $directory = str_replace("public/assets/", "", $input['folder']);

        if ($request->has('image')) {

            $image = $request->file('image');
            $originalImage = $request->file('image');
            $profileImage = date('YmdHis') . "." . $image->getClientOriginalExtension();
            $destinationPath = 'images/import/' . $directory;

            if ($image->getClientOriginalExtension() === 'svg') {
                $image->move($destinationPath, $profileImage);

            } else {
                $image = Image::make($image);

                if ($input['orientation'] === 'paysage') {
                    switch ($input['tallpaysage']) {
                        case 'xs':
                            $image->resize(120, null, function ($constraint) {
                                $constraint->aspectRatio();
                            })->save($destinationPath . "/" . $profileImage);
                            break;
                        case 's':
                            $image->resize(240, null, function ($constraint) {
                                $constraint->aspectRatio();
                            })->save($destinationPath . "/" . $profileImage);
                            break;
                        case 'm':
                            $image->resize(480, null, function ($constraint) {
                                $constraint->aspectRatio();
                            })->save($destinationPath . "/" . $profileImage);
                            break;
                        case 'l':
                            $image->resize(960, null, function ($constraint) {
                                $constraint->aspectRatio();
                            })->save($destinationPath . "/" . $profileImage);
                            break;
                        case 'xl':
                            $image->resize(1200, null, function ($constraint) {
                                $constraint->aspectRatio();
                            })->save($destinationPath . "/" . $profileImage);
                            break;
                        case '2xl':
                            $image->resize(1920, null, function ($constraint) {
                                $constraint->aspectRatio();
                            })->save($destinationPath . "/" . $profileImage);
                            break;
                        case '3xl':
                            $image->resize(2400, null, function ($constraint) {
                                $constraint->aspectRatio();
                            })->save($destinationPath . "/" . $profileImage);
                            break;
                    }
                } elseif ($input['orientation'] === 'portrait') {
                    switch ($input['tallportrait']) {
                        case 'xs':
                            $image->resize(null, 90, function ($constraint) {
                                $constraint->aspectRatio();
                            })->save($destinationPath . "/" . $profileImage);
                            break;
                        case 's':
                            $image->resize(null, 180, function ($constraint) {
                                $constraint->aspectRatio();
                            })->save($destinationPath . "/" . $profileImage);
                            break;
                        case 'm':
                            $image->resize(null, 360, function ($constraint) {
                                $constraint->aspectRatio();
                            })->save($destinationPath . "/" . $profileImage);
                            break;
                        case 'l':
                            $image->resize(null, 720, function ($constraint) {
                                $constraint->aspectRatio();
                            })->save($destinationPath . "/" . $profileImage);
                            break;
                        case 'xl':
                            $image->resize(null, 900, function ($constraint) {
                                $constraint->aspectRatio();
                            })->save($destinationPath . "/" . $profileImage);
                            break;
                        case '2xl':
                            $image->resize(null, 1440, function ($constraint) {
                                $constraint->aspectRatio();
                            })->save($destinationPath . "/" . $profileImage);
                            break;
                        case '3xl':
                            $image->resize(null, 1800, function ($constraint) {
                                $constraint->aspectRatio();
                            })->save($destinationPath . "/" . $profileImage);
                            break;
                    }
                } else {
                    if ($input['width'] !== null && $input['height'] === null) {
                        $image->resize($input['width'], null, function ($constraint) {
                            $constraint->aspectRatio();
                        })->save($destinationPath . "/" . $profileImage);
                    } elseif ($input['width'] === null && $input['height'] !== null) {
                        $image->resize(null, $input['height'], function ($constraint) {
                            $constraint->aspectRatio();
                        })->save($destinationPath . "/" . $profileImage);
                    } else {
                        $image->resize(600, 600, function ($constraint) {
                            $constraint->aspectRatio();
                        })->save($destinationPath . "/" . $profileImage);
                    }
                }
            }

            $path = "/" . "$destinationPath" . "/" . $profileImage;
            $size = $image->filesize();
            $width = $image->width();
            $height = $image->height();

            $image = new Picture();
            $image->name = $input['name'];
            $image->detail = $input['detail'];
            $image->image = $profileImage;
            $image->path = "/" . "$destinationPath" . "/" . $profileImage;
            $image->save($input);

            if ($originalImage->getClientOriginalExtension() !== 'svg') {
                $informations = $input['name'] . ", poids : " . $size / 1000 . " Ko soit " . $size / 1000000 . " Mo, L x H : " . $width . "x" . $height . " px";
            } else {
                $informations = "SVG ajouté";
            }
        }

        return redirect()->route('pictures.index')
            ->with('success', 'Image créée avec succès')
            ->with('informations', $informations)
            ->with('path', $path);

//        return back()
//            ->with('success','Image créée avec succès')
//            ->with('path',$path);
    }

    public function edit(Picture $picture)
    {
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);

        return view('contents.images.editImage', compact('picture'), ['directories' => $directories]);
    }

    public function manageUpdate (Request $request, $id)
    {
        $updateImage = Picture::findOrFail($id);
        $updateImage->visibility = $request->input('visibility');
        $updateImage->save();

        return redirect()->route('pictures.index')->with('success', 'Image mise à jour avec succès');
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

    public function Url_Rewriting($name)
    {
        // On supprime tous les caractères spéciaux en ne gardant que les alphanumériques :
        $name = preg_replace('#[^0-9a-z]+#i', '-', $name);

        // On supprime les accents
        str_replace(
            'ÀÁÂàÄÅàáâàäåÒÓÔÕÖØòóôõöøÈÉÊËèéêëÇçÌÍÎÏ' . 'ìíîïÙÚÛÜùúûüÿÑñ',
            'AAAAAAaaaaaaOOOOOOooooooEEEEeeeeCcIIIIiiiiUUUUuuuuyNn',
            $name
        );

        // On remplace les espaces et les apostrophes par des tirets et on met tout en minuscule
        $name = strtolower(preg_replace('#[[:space:]]+#', '-', $name));

        // On remplace les tirets multiples qui se suivent par un seul tiret
        $name = preg_replace('#-{2,3}#', '-', $name);

        return $name;
    }
}
