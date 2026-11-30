<?php

namespace App\Http\Controllers;

use App\Support\Visibility;
use Illuminate\Validation\Rule;
use App\Support\ImportFolders;
use App\Models\Brand;
use App\Models\Picture;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;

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

        $directoriesList = str_replace("public/assets/", "", ImportFolders::all());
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
        $optionVisibility = Visibility::LABELS;

        return view('contents.images.manageImages', compact('pictures','RHPictures', 'directories', 'query', 'countPictures', 'countRHPictures', 'optionVisibility'))
            ->with('i', (request()->input('page', 1) - 1) * 20);
    }

    public function create()
    {
        $directories = ImportFolders::names();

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
            'image' => 'required|image:allow_svg|mimes:jpeg,png,jpg,svg,webp|max:8192', // Laravel 12+ : le SVG doit être autorisé explicitement
            // Un des dossiers réels de public/images/import : empêche aussi d'écrire ailleurs (../).
            'folder' => ['required', Rule::in(ImportFolders::names())],
        ]);

        $input = $request->all();
        $directory = str_replace("public/assets/", "", $input['folder']);

        $informations = $path = null;
        if ($request->has('image')) {

            $image = $request->file('image');
            // N3 : partie aléatoire, sinon deux envois dans la même seconde s'écrasent (et partagent un fichier, cf. N2).
            // Extension tirée du contenu, comme N1 (avant : celle donnée par le client).
            $extension = $image->guessExtension();
            // F6 : JPEG et PNG enregistrés en WebP (Intervention choisit le format d'après l'extension) : 25 à 35 % plus
            // légers à qualité égale, transparence gardée. Les SVG restent tels quels.
            $profileImage = now()->format('YmdHis') . '-' . Str::lower(Str::random(6)) . '.' . ($extension === 'svg' ? 'svg' : 'webp');
            $destinationPath = 'images/import/' . $directory;

            if ($extension === 'svg') {
                $image->move($destinationPath, $profileImage);

            } else {
                $image = (config('image.driver') === 'gd' ? ImageManager::gd() : ImageManager::imagick())->read($image);

                if ($input['orientation'] === 'paysage') {
                    switch ($input['tallpaysage']) {
                        case 'xs':
                            $image->scale(width: 120)->save($destinationPath . "/" . $profileImage);
                            break;
                        case 's':
                            $image->scale(width: 240)->save($destinationPath . "/" . $profileImage);
                            break;
                        case 'm':
                            $image->scale(width: 480)->save($destinationPath . "/" . $profileImage);
                            break;
                        case 'l':
                            $image->scale(width: 960)->save($destinationPath . "/" . $profileImage);
                            break;
                        case 'xl':
                            $image->scale(width: 1200)->save($destinationPath . "/" . $profileImage);
                            break;
                        case '2xl':
                            $image->scale(width: 1920)->save($destinationPath . "/" . $profileImage);
                            break;
                        case '3xl':
                            $image->scale(width: 2400)->save($destinationPath . "/" . $profileImage);
                            break;
                    }
                } elseif ($input['orientation'] === 'portrait') {
                    switch ($input['tallportrait']) {
                        case 'xs':
                            $image->scale(height: 90)->save($destinationPath . "/" . $profileImage);
                            break;
                        case 's':
                            $image->scale(height: 180)->save($destinationPath . "/" . $profileImage);
                            break;
                        case 'm':
                            $image->scale(height: 360)->save($destinationPath . "/" . $profileImage);
                            break;
                        case 'l':
                            $image->scale(height: 720)->save($destinationPath . "/" . $profileImage);
                            break;
                        case 'xl':
                            $image->scale(height: 900)->save($destinationPath . "/" . $profileImage);
                            break;
                        case '2xl':
                            $image->scale(height: 1440)->save($destinationPath . "/" . $profileImage);
                            break;
                        case '3xl':
                            $image->scale(height: 1800)->save($destinationPath . "/" . $profileImage);
                            break;
                    }
                } else {
                    if ($input['width'] !== null && $input['height'] === null) {
                        $image->scale(width: (int) $input['width'])->save($destinationPath . "/" . $profileImage);
                    } elseif ($input['width'] === null && $input['height'] !== null) {
                        $image->scale(height: (int) $input['height'])->save($destinationPath . "/" . $profileImage);
                    } else {
                        $image->scale(600, 600)->save($destinationPath . "/" . $profileImage);
                    }
                }
            }

            // Avant que $image ne devienne le modèle Picture : on lit encore l'image redimensionnée.
            if ($extension !== 'svg') {
                $size = filesize($destinationPath . "/" . $profileImage);
                $informations = $input['name'] . ", poids : " . $size / 1000 . " Ko soit " . $size / 1000000 . " Mo, L x H : " . $image->width() . "x" . $image->height() . " px";
            } else {
                $informations = "SVG ajouté";
            }

            $path = "/" . "$destinationPath" . "/" . $profileImage;

            $image = new Picture();
            $image->name = $input['name'];
            $image->detail = $input['detail'];
            $image->image = $profileImage;
            $image->path = "/" . "$destinationPath" . "/" . $profileImage;
            $image->save($input);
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
        $directories = ImportFolders::names();

        return view('contents.images.editImage', compact('picture'), ['directories' => $directories]);
    }

    public function manageUpdate(Request $request, $id)
    {
        $this->toggleVisibility($request, Picture::class, $id);

        return redirect()->route('pictures.index')->with('success', 'Image mise à jour avec succès');
    }

    public function update(Request $request, Picture $picture)
    {
        $request->validate([
            'name' => 'required',
            'detail' => 'required'
        ]);

        // N4 : la description n'était jamais enregistrée (absente de $fillable).
        // N7 : on ne remplace plus le fichier ici (le formulaire n'en envoie pas) ; avant, un fichier envoyé
        // aurait écrit son chemin temporaire PHP dans la colonne `image`.
        $picture->update($request->only('name', 'detail'));

        return redirect()->route('pictures.index')
            ->with('success', 'Image mise à jour avec succès');
    }

    public function destroy(Picture $picture)
    {
        // N2 : le fichier de cette image seulement (avant : tout fichier du même nom dans chaque dossier),
        // et pas s'il sert encore à une autre ligne (doubles envois, cf. N3) ou d'aperçu à une vidéo.
        $shared = Picture::where('path', $picture->path)->whereKeyNot($picture->getKey())->exists()
            || Video::where('pathimage', $picture->path)->exists();

        if (! $shared) {
            File::delete(public_path($picture->path));
        }

        $picture->delete();

        return redirect()->route('pictures.index')
            ->with('success', 'Image supprimée avec succès');
    }

}
