<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use DB;
use Illuminate\Http\Request;
use function MongoDB\BSON\fromJSON;

class SearchController extends Controller
{
    public function index()
    {
        $products = Product::select('products.name', 'products.brand','products.urlProduct','products.description','products.src','products.alt')
            ->where('visibility', '=', 'on')
            ->get();

        $brands = Brand::select('brands.name', 'brands.urlBrand','brands.description','brands.src','brands.alt')
            ->where('visibility', '=', 'on')
            ->get();

        $searchValues = ['products' => $products,'brands' => $brands];
        return response()->json($searchValues);
    }
}
