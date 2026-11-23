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

        return view('contents.agence.addAgence', compact('directories', 'images'));
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteAgence = Agence::findOrFail($id);
        $deleteAgence->delete();

        return view('contents.agence.agenceDelete', compact('id'));
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $images      = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $editAgence  = Agence::findOrFail($id);

        return view('contents.agence.editAgence', compact('editAgence', 'directories', 'images'));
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

        return view('contents.agence.manageAgences', compact('agences'));
    }

    // Méthode montrant l'ajout
    // Champs facultatifs : « MO Shop » (boutique en ligne) n'a ni adresse, ni horaires, ni téléphone.
    public function show(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:45',
            'localisation'   => 'required|string|max:255',
            'latitude'       => 'required|numeric|between:-90,90',
            'longitude'      => 'required|numeric|between:-180,180',
            'logo'           => 'required|string|max:255',
            'alt'            => 'required|string|max:90',
            'address'        => 'nullable|string|max:255',
            'postal_code'    => 'required|integer',
            'city'           => 'nullable|string|max:255',
            'country'        => 'nullable|string|max:90',
            'hours_week'     => 'nullable|string|max:45',
            'hours_end_week' => 'nullable|string|max:45',
            'hours_weekend'  => 'nullable|string|max:45',
            'phone'          => 'nullable|string|max:45',
            'mail'           => 'nullable|email|max:45',
        ]);

        $newAgence                 = new Agence();
        $newAgence->name           = $request->input('name');
        $newAgence->localisation   = $request->input('localisation');
        $newAgence->latitude       = $request->input('latitude');
        $newAgence->longitude      = $request->input('longitude');
        $newAgence->logo           = $request->input('logo');
        $newAgence->alt            = $request->input('alt');
        $newAgence->address        = (string) $request->input('address');
        $newAgence->postal_code    = $request->input('postal_code');
        $newAgence->city           = (string) $request->input('city');
        $newAgence->country        = (string) $request->input('country');
        $newAgence->hours_week     = (string) $request->input('hours_week');
        $newAgence->hours_end_week = (string) $request->input('hours_end_week');
        $newAgence->hours_weekend  = (string) $request->input('hours_weekend');
        $newAgence->phone          = (string) $request->input('phone');
        $newAgence->mail           = (string) $request->input('mail');
        $newAgence->save();

        return view('contents.agence.addedAgence', compact('newAgence'));
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'           => 'required|string|max:45',
            'localisation'   => 'required|string|max:255',
            'latitude'       => 'required|numeric|between:-90,90',
            'longitude'      => 'required|numeric|between:-180,180',
            'logo'           => 'required|string|max:255',
            'alt'            => 'required|string|max:90',
            'address'        => 'nullable|string|max:255',
            'postal_code'    => 'required|integer',
            'city'           => 'nullable|string|max:255',
            'country'        => 'nullable|string|max:90',
            'hours_week'     => 'nullable|string|max:45',
            'hours_end_week' => 'nullable|string|max:45',
            'hours_weekend'  => 'nullable|string|max:45',
            'phone'          => 'nullable|string|max:45',
            'mail'           => 'nullable|email|max:45',
        ]);

        $updateAgence                 = Agence::findOrFail($id);
        $updateAgence->name           = $request->input('name');
        $updateAgence->localisation   = $request->input('localisation');
        $updateAgence->latitude       = $request->input('latitude');
        $updateAgence->longitude      = $request->input('longitude');
        $updateAgence->logo           = $request->input('logo');
        $updateAgence->alt            = $request->input('alt');
        $updateAgence->address        = (string) $request->input('address');
        $updateAgence->postal_code    = $request->input('postal_code');
        $updateAgence->city           = (string) $request->input('city');
        $updateAgence->country        = (string) $request->input('country');
        $updateAgence->hours_week     = (string) $request->input('hours_week');
        $updateAgence->hours_end_week = (string) $request->input('hours_end_week');
        $updateAgence->hours_weekend  = (string) $request->input('hours_weekend');
        $updateAgence->phone          = (string) $request->input('phone');
        $updateAgence->mail           = (string) $request->input('mail');
        $updateAgence->save();

        return view('contents.agence.editedAgence', compact('updateAgence'));
    }
}
