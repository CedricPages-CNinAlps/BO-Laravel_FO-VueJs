<?php

namespace App\Http\Controllers;

use App\Models\HeaderOnglet;
use function shell_exec;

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
