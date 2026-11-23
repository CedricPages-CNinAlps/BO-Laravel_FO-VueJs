<?php

namespace App\Http\Controllers;

use App\Models\HeaderOnglet;

class HomeController extends Controller
{
    public function __invoke()
    {
        $onglets = HeaderOnglet::all();
        return view('home', ['onglets' => $onglets]);
    }

//    public function index()
//    {
//        $onglets = HeaderOnglet::all();
//        return view('home', ['onglets' => $onglets]);
//    }
}
