<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\DeletedUrl;
use App\Models\Limit;
use App\Models\Picture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $images      = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);

        return view('contents.brand.addBrand', compact('directories', 'images'));
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteBrand = Brand::findOrFail($id);

        $newDeletedURL = new DeletedUrl();
        $newDeletedURL->pageOrigine = 'Liste marques';
        $newDeletedURL->urlDeleted = '/nos-marques/'.$deleteBrand['urlBrand'];
        $newDeletedURL->urlRedirect = '/nos-marques';
        $newDeletedURL->save();

        $deleteBrand->delete();

        return view('contents.brand.brandDelete', compact('id'));
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $images      = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $editBrand = Brand::findOrFail($id);

        return view('contents.brand.editBrand', compact('editBrand', 'directories', 'images'));
    }

    public function view($id)
    {
        $showBrand = Brand::findOrFail($id);

        return view('contents.brand.showBrand', compact('showBrand'));
    }

    public function index()
    {
        $brands = Brand::where('visibility', 'on')->get(); // C7 : seuls les éléments en ligne sont publics

        return response()->json($brands);
    }

    // Méthode pour le back-office
    public function manageBrands(Request $request)
    {
        $query = $request->all();

        $brands = Brand::orderBy('priority','asc')
            ->when($request->queryName, function ($query, $queryName) {
                return $query->where('name', 'like', '%'.$queryName.'%');
            })
            ->when($request->queryDescription, function ($query, $queryDescription) {
                return $query->where('description', 'like', '%'.$queryDescription.'%');
            })
            ->when($request->queryMetiers, function ($query, $queryMetiers) {
                return $query->where('trade', 'like', '%'.$queryMetiers.'%');
            })
            ->when($request->queryCategorie, function ($query, $queryCategorie) {
                return $query->where('category', 'like', '%'.$queryCategorie.'%');
            })
            ->when($request->queryVisibility, function ($query, $queryVisibility) {
                return $query->where('visibility', 'like', '%' . $queryVisibility . '%');
            })
            ->paginate(10);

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

        $countBrands = Brand::count();
        $countBrandsVisible = Brand::where('visibility', 'like', '%on%')->count();
        $allBrands = Brand::orderBy('priority','asc')->get();
        $limitBrand = Limit::all();

        return view('contents.brand.manageBrands', compact('brands','query', 'optionVisibility', 'countBrands', 'countBrandsVisible','allBrands','limitBrand'))
            ->with('i', (request()->input('page', 1) - 1) * 10);
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newBrand                = new Brand();
        ($request->input('priority') !== null) ? $newBrand->priority = $request->input('priority') : $newBrand->priority = 1000;
        $newBrand->visibility = 'null';
        $newBrand->name         = $request->input('name');

        $urlBrandGenerate = $this->Url_Rewriting($newBrand->name);
        $url = Brand::select('urlBrand')->where('urlBrand', '=', $urlBrandGenerate)->value('urlBrand');
        $urlCount = Brand::select('urlBrand')->where('urlBrand', '=', $urlBrandGenerate)->count();

        $newBrand->description   = $request->input('description');
        $newBrand->category   = $request->input('category');
        $newBrand->trade   = $request->input('trade');
        $newBrand->src           = $request->input('src');
        $newBrand->alt           = $request->input('alt');
        $newBrand->linkshop           = $request->input('linkshop');

        if ($url !== null && $urlCount === 1) {
            echo '<script>alert("La marque existe déjà ! Cliquer sur OK est vous serez redirigez sur la page générale.")</script>';
            return redirect()->route('brands-manage');
        } else {
                $newBrand->urlBrand    = $urlBrandGenerate;
                $newBrand->save();
            return view('contents.brand.addedBrand', compact('newBrand'));
        }
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateBrand        = Brand::findOrFail($id);
        ($request->input('priority') !== null) ? $updateBrand->priority = $request->input('priority') : $updateBrand->priority = 1000;
        $updateBrand->visibility = $updateBrand->visibility;
        $updateBrand->name         = $request->input('name');
        $updateBrand->description   = $request->input('description');
        $updateBrand->category   = $request->input('category');
        $updateBrand->trade   = $request->input('trade');
        $updateBrand->src           = $request->input('src');
        $updateBrand->alt           = $request->input('alt');
        $updateBrand->linkshop           = $request->input('linkshop');
        $updateBrand->save();

        return view('contents.brand.editedBrand', compact('updateBrand'));
    }

    public function manageUpdate(Request $request, $id)
    {
        $updateBrand = Brand::findOrFail($id);
        $updateBrand->visibility = $request->input('visibility');
        $updateBrand->save();

        return redirect()->route('brands-manage');
    }

    public function Url_Rewriting($name)
    {
        // On remplace les accents par des lettres sans
        $deletAccents=str_replace(
            array('Æ','æ','Œ','œ','À','Á','Â','Ä','Å','à','á','â','à','ä','å','Ò','Ó','Ô','Õ','Ö','Ø','ò','ó','ô','õ','ö','ø','È','É','Ê','Ë','è','é','ê','ë','Ç','ç','Ì','Í','Î','Ï','ì','í','î','ï','Ù','Ú','Û','Ü','ù','ú','û','ü','ÿ','Ñ','ñ','+'),
            array('ae','ae','oe','oe','a','a','a','a','a','a','a','a','a','a','a','o','o','o','o','o','o','o','o','o','o','o','o','e','e','e','e','e','e','e','e','c','c','i','i','i','i','i','i','i','i','u','u','u','u','u','u','u','u','y','n','n','-plus'),
            trim($name)
        );

        $name=preg_replace('#[^0-9a-z]+#i', '-', trim($deletAccents));

        // On remplace les tirets multiples qui se suivent par un seul tiret
        $name = preg_replace('#-{2,3}#', '-', trim($name));

        // On remplace les espaces et les apostrophes par des tirets et on met tout en minuscule
        $name = strtolower(preg_replace('#[[:space:]]+#', '-', trim($name)));

        return $name;
    }
}
