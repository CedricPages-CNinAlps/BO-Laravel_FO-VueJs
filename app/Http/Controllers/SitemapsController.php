<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\HeaderOnglet;
use App\Models\Picture;
use App\Models\Post;
use App\Models\Product;
use App\Models\Video;
use Illuminate\Http\Request;

class SitemapsController extends Controller
{

    public function index()
    {
        $headers = HeaderOnglet::all();
        $posts = Post::all();
        $brands = Brand::all();
        $products = Product::all();
        $videos = Video::all();
        $images = Picture::all();
        return response()->view('contents.autoSiteMap.index', [
            'headers' => $headers, 'posts' => $posts,'brands' => $brands,'products' => $products, 'videos' => $videos, 'images' => $images
        ])->header('Content-Type', 'text/xml');
    }

}
