<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\HeaderOnglet;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;

class SitemapsController extends Controller
{

    public function index()
    {
        $headers = HeaderOnglet::all();
        $posts = Post::all();
        $brands = Brand::all();
        $products = Product::all();
        return response()->view('contents.autoSiteMap.index', [
            'headers' => $headers, 'posts' => $posts,'brands' => $brands,'products' => $products,
        ])->header('Content-Type', 'text/xml');
    }

}
