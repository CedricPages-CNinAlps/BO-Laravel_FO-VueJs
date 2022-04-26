<?php

namespace App\Http\Controllers;

use App\Models\Brand;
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
        $deleteBrand = Brand::find($id);
        $deleteBrand->delete();

        return view('contents.brand.brandDelete', compact('id'));
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $images      = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $editBrand = Brand::find($id);

        return view('contents.brand.editBrand', compact('editBrand', 'directories', 'images'));
    }

    public function view($id)
    {
        $showBrand = Brand::find($id);

        return view('contents.brand.showBrand', compact('showBrand'));
    }

    public function index()
    {
        $brands = Brand::all();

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
            ->paginate(5);

        $countBrands = Brand::count();
        $allBrands = Brand::orderBy('priority','asc')->get();
        $limitProduct = Limit::all();

        return view('contents.brand.manageBrands', compact('brands','query', 'countBrands','allBrands','limitProduct'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newBrand                = new Brand();
        ($request->input('priority') !== null) ? $newBrand->priority = $request->input('priority') : $newBrand->priority = 1000;
        $newBrand->name         = $request->input('name');
        $newBrand->urlBrand    = $this->Url_Rewriting($newBrand->name);
        $newBrand->description   = $request->input('description');
        $newBrand->category   = $request->input('category');
        $newBrand->trade   = $request->input('trade');
        $newBrand->src           = $request->input('src');
        $newBrand->alt           = $request->input('alt');
        $newBrand->save();

        return view('contents.brand.addedBrand', compact('newBrand'));
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateBrand        = Brand::find($id);
        ($request->input('priority') !== null) ? $updateBrand->priority = $request->input('priority') : $updateBrand->priority = 1000;
        $updateBrand->name         = $request->input('name');
        $updateBrand->description   = $request->input('description');
        $updateBrand->category   = $request->input('category');
        $updateBrand->trade   = $request->input('trade');
        $updateBrand->src           = $request->input('src');
        $updateBrand->alt           = $request->input('alt');
        $updateBrand->save();

        return view('contents.brand.editedBrand', compact('updateBrand'));
    }

    public function Url_Rewriting($name)
    {
        // On supprime tous les caractères spéciaux en ne gardant que les alphanumériques :
        $name = preg_replace('#[^0-9a-z]+#i', '-', $name);

        // On supprime les accents
        str_replace(
            'ÀÁÂàÄÅàáâàäåÒÓÔÕÖØòóôõöøÈÉÊËèéêëÇçÌÍÎÏ'.'ìíîïÙÚÛÜùúûüÿÑñ',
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
