<?php

namespace App\Http\Controllers;

use App\Models\HeaderOnglet;
//use App\Models\Image;
use App\Models\Jumbotron;
use App\Models\Picture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JumbotronController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $images      = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $onglets     = HeaderOnglet::all();

        return view('contents.jumbotron.addJumbotron', ['onglets' => $onglets, 'directories' => $directories, 'images' => $images]);
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteJumbotron = Jumbotron::find($id);
        $deleteJumbotron->delete();

        return view('contents.jumbotron.jumbotronDelete', ['id' => $id]);
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $images        = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $editJumbotron = Jumbotron::find($id);
        $onglets       = HeaderOnglet::all();

        return view('contents.jumbotron.editJumbotron', ['editJumbotron' => $editJumbotron, 'onglets' => $onglets, 'directories' => $directories, 'images' => $images]);
    }

    public function index()
    {
        $jumbotrons = Jumbotron::all();

        return response()->json($jumbotrons);
    }

    // Méthode pour le back-office
    public function manageJumbotrons()
    {
        $jumbotrons = Jumbotron::all();
        $onglets    = HeaderOnglet::all();

        return view('contents.jumbotron.manageJumbotrons', ['jumbotrons' => $jumbotrons, 'onglets' => $onglets]);
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newJumbotron                    = new Jumbotron();
        $newJumbotron->header_onglets_id = $request->input('header_onglets_id');
        $newJumbotron->title             = $request->input('title');
        $newJumbotron->content           = $request->input('content');
        $newJumbotron->img               = $request->input('img');
        $newJumbotron->alt               = $request->input('alt');
        $newJumbotron->save();

        return view('contents.jumbotron.addedJumbotron', ['newJumbotron' => $newJumbotron]);
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateJumbotron                    = Jumbotron::find($id);
        $updateJumbotron->header_onglets_id = $request->input('header_onglets_id');
        $updateJumbotron->title             = $request->input('title');
        $updateJumbotron->content           = $request->input('content');
        $updateJumbotron->img               = $request->input('img');
        $updateJumbotron->alt               = $request->input('alt');
        $updateJumbotron->save();

        return view('contents.jumbotron.editedJumbotron', ['updateJumbotron' => $updateJumbotron]);
    }
}
