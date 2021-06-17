<?php

namespace App\Http\Controllers;

use App\Models\HeaderOnglet;
use Illuminate\Http\Request;

class HeaderOngletController extends Controller
{

    public function index()
    {
        $onglets = HeaderOnglet::all();
        return response()->json($onglets);
    }

    public function manageOnglets()
    {
        $onglets = HeaderOnglet::all();
        return view('contents.header.manageHeader', ['onglets' => $onglets]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
