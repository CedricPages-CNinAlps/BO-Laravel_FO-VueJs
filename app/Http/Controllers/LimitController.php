<?php

namespace App\Http\Controllers;

use App\Support\ImportFolders;
use App\Models\Brand;
use App\Models\Limit;
use App\Models\Picture;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class LimitController extends Controller
{
    public function index()
    {
        $limits = Limit::all();

        return response()->json($limits);
    }

    // Méthode pour le back-office
    public function manageLimits()
    {
        $limits = Limit::all();
//        $products = Product::select('category')->whereNotNull('category')->get()->unique('category');
        $products = Product::select('category')->whereNotNull('category')->get();
        $categories = [];
        for ($i = 0; $i < count($products); $i++){
            if (!empty($products[$i]['category'])) {
                $intermed = $categories;
                $val = explode(',', $products[$i]['category']);
                $cat = array_merge($intermed, $val);
                $categories = Arr::sort($cat);
            }
        }
        $categories = array_unique($categories);

        $allBrands = Brand::orderBy('priority','asc')->get();
        $allProducts = Product::all();
        $allPosts = Post::all();

        return view('contents.homepage.manageHomepageInformations', compact('limits','categories','allBrands','allProducts','allPosts'));
    }

    public function manageUpdate(Request $request, $id)
    {
        $request->validate([
            'category' => 'nullable|string|max:256',
        ]);

        $update = Limit::findOrFail($id);
        $update->category = $request->get('category');
        $update->save();

        return redirect()->route('homepage-manage');
    }

    public function manageUpdateVisibility(Request $request, $id)
    {
        $this->toggleVisibility($request, Limit::class, $id);

        return redirect()->route('homepage-manage');
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {

        $editLimit = Limit::findOrFail($id);
        $images      = Picture::forPicker(['other'], $editLimit->only(['img']))->get();
        $directories = ImportFolders::names();
//        $products = Product::select('category')->whereNotNull('category')->get()->unique('category');
        $products = Product::select('category')->whereNotNull('category')->get();
        $categories = [];
        for ($i = 0; $i < count($products); $i++){
            if (!empty($products[$i]['category'])) {
                $intermed = $categories;
                $val = explode(',', $products[$i]['category']);
                $cat = array_merge($intermed, $val);
                $categories = Arr::sort($cat);
            }
        }
        $categories = array_unique($categories);

        return view('contents.homepage.editHomepageInformations', compact('editLimit','categories','directories', 'images'));
    }

    // Méthode montrant la mise à jour
    public function update(Request $request,$id)
    {
        $request->validate([
            'category' => 'nullable|string|max:256',
            'alt'      => 'nullable|string|max:256',
            'img'      => 'nullable|string|max:256',
            'linkshop' => 'nullable|string',
        ]);

        $updateLimit = Limit::findOrFail($id);
        $updateLimit->category = $request->get('category');
        $updateLimit->alt = $request->get('alt');
        $updateLimit->img = $request->get('img');
        $updateLimit->linkshop = $request->input('linkshop');
        $updateLimit->save();

        return redirect()->route('homepage-manage');
    }

    // N10 : nombre d'éléments affichés (produits, marques, articles), depuis leur liste ou la page d'accueil du BO.
    // Avant : 6 méthodes identiques ; la page de retour vient de la route (->defaults('back', …)).
    public function limitValueUpdate(Request $request, $id, string $back)
    {
        $request->validate([
            'limitvalue' => 'required|integer|min:0',
        ]);

        $updateLimit = Limit::findOrFail($id);
        $updateLimit->limitvalue = $request->get('limitvalue');
        $updateLimit->save();

        return redirect()->route($back);
    }
}
