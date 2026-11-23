<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Limit;
use App\Models\Picture;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use function React\Promise\map;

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
                $categories = array_sort($cat);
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
        $request->validate([
            'visibility' => 'required|in:on,null',
        ]);

        $updateCategoryVisibility = Limit::findOrFail($id);
        $updateCategoryVisibility->visibility = $request->input('visibility');
        $updateCategoryVisibility->save();

        return redirect()->route('homepage-manage');
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $images      = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);

        $editLimit = Limit::findOrFail($id);
//        $products = Product::select('category')->whereNotNull('category')->get()->unique('category');
        $products = Product::select('category')->whereNotNull('category')->get();
        $categories = [];
        for ($i = 0; $i < count($products); $i++){
            if (!empty($products[$i]['category'])) {
                $intermed = $categories;
                $val = explode(',', $products[$i]['category']);
                $cat = array_merge($intermed, $val);
                $categories = array_sort($cat);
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

    public function productLimitUpdate(Request $request,$id)
    {
        $request->validate([
            'limitvalue' => 'required|integer|min:0',
        ]);

        $updateLimit = Limit::findOrFail($id);
        $updateLimit->limitvalue = $request->get('limitvalue');
        $updateLimit->save();

        return redirect()->route('products-manage');
    }

    public function brandLimitUpdate(Request $request,$id)
    {
        $request->validate([
            'limitvalue' => 'required|integer|min:0',
        ]);

        $updateLimit = Limit::findOrFail($id);
        $updateLimit->limitvalue = $request->get('limitvalue');
        $updateLimit->save();

        return redirect()->route('brands-manage');
    }

    public function postLimitUpdate(Request $request,$id)
    {
        $request->validate([
            'limitvalue' => 'required|integer|min:0',
        ]);

        $updateLimit = Limit::findOrFail($id);
        $updateLimit->limitvalue = $request->get('limitvalue');
        $updateLimit->save();

        return redirect()->route('posts-manage');
    }

    public function homeProductLimitUpdate(Request $request,$id)
    {
        $request->validate([
            'limitvalue' => 'required|integer|min:0',
        ]);

        $updateLimit = Limit::findOrFail($id);
        $updateLimit->limitvalue = $request->get('limitvalue');
        $updateLimit->save();

        return redirect()->route('homepage-manage');
    }

    public function homeBrandLimitUpdate(Request $request,$id)
    {
        $request->validate([
            'limitvalue' => 'required|integer|min:0',
        ]);

        $updateLimit = Limit::findOrFail($id);
        $updateLimit->limitvalue = $request->get('limitvalue');
        $updateLimit->save();

        return redirect()->route('homepage-manage');
    }

    public function homePostLimitUpdate(Request $request,$id)
    {
        $request->validate([
            'limitvalue' => 'required|integer|min:0',
        ]);

        $updateLimit = Limit::findOrFail($id);
        $updateLimit->limitvalue = $request->get('limitvalue');
        $updateLimit->save();

        return redirect()->route('homepage-manage');
    }
}
