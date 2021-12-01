<?php

namespace App\Http\Controllers;

use App\Models\Agence;
//use App\Models\Image;
use App\Models\Picture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AgenceController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $images      = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);

        return view('contents.agence.addAgence', ['directories' => $directories, 'images' => $images]);
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteAgence = Agence::find($id);
        $deleteAgence->delete();

        return view('contents.agence.agenceDelete', ['id' => $id]);
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $images      = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $editAgence  = Agence::find($id);

        return view('contents.agence.editAgence', ['editAgence' => $editAgence, 'directories' => $directories, 'images' => $images]);
    }

    // Méthode pour le front-office
    public function index()
    {
        $agences = Agence::all();

        return response()->json($agences);
    }

    // Méthode pour le back-office
    public function manageAgences()
    {
        $agences = Agence::all();

        return view('contents.agence.manageAgences', ['agences' => $agences]);
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newAgence                 = new Agence();
        $newAgence->name           = $request->input('name');
        $newAgence->localisation   = $request->input('localisation');
        $newAgence->latitude       = $request->input('latitude');
        $newAgence->longitude      = $request->input('longitude');
        $newAgence->logo           = $request->input('logo');
        $newAgence->alt            = $request->input('alt');
        $newAgence->address        = $request->input('address');
        $newAgence->postal_code    = $request->input('postal_code');
        $newAgence->city           = $request->input('city');
        $newAgence->country        = $request->input('country');
        $newAgence->hours_week     = $request->input('hours_week');
        $newAgence->hours_end_week = $request->input('hours_end_week');
        $newAgence->hours_weekend  = $request->input('hours_weekend');
        $newAgence->phone          = $request->input('phone');
        $newAgence->mail           = $request->input('mail');
        $newAgence->save();

        return view('contents.agence.addedAgence', ['newAgence' => $newAgence]);
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateAgence                 = Agence::find($id);
        $updateAgence->name           = $request->input('name');
        $updateAgence->localisation   = $request->input('localisation');
        $updateAgence->latitude       = $request->input('latitude');
        $updateAgence->longitude      = $request->input('longitude');
        $updateAgence->logo           = $request->input('logo');
        $updateAgence->alt            = $request->input('alt');
        $updateAgence->address        = $request->input('address');
        $updateAgence->postal_code    = $request->input('postal_code');
        $updateAgence->city           = $request->input('city');
        $updateAgence->country        = $request->input('country');
        $updateAgence->hours_week     = $request->input('hours_week');
        $updateAgence->hours_end_week = $request->input('hours_end_week');
        $updateAgence->hours_weekend  = $request->input('hours_weekend');
        $updateAgence->phone          = $request->input('phone');
        $updateAgence->mail           = $request->input('mail');
        $updateAgence->save();

        return view('contents.agence.editedAgence', ['updateAgence' => $updateAgence]);
    }
}
