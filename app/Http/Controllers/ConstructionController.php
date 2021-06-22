<?php

namespace App\Http\Controllers;

use App\Models\Construction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ConstructionController extends Controller
{

    public function index()
    {
        $chantiers = Construction::all();
        return response()->json($chantiers);
    }

    // Méthode pour le back-office
    public function manageChantiers()
    {
        $chantiers = Construction::all();
        return view('contents.chantier.manageChantiers', ['chantiers' => $chantiers]);
    }

    // Méthode pour appeler la page d'ajout
    public function create()
    {
        return view('contents.chantier.addChantier');
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newChantier = new Construction;
        $newChantier->name = $request->input('name');
        $newChantier->description = $request->input('description');
        $newChantier->save();
        return view('contents.chantier.addedChantier', ['newChantier' => $newChantier]);
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editChantier = Construction::find($id);
        return view('contents.chantier.editChantier', ['editChantier' => $editChantier]);
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateChantier = Construction::find($id);
        $updateChantier->name = $request->input('name');
        $updateChantier->description = $request->input('description');
        $updateChantier->save();
        return view('contents.chantier.editedChantier', ['updateChantier' => $updateChantier]);
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteChantier = Construction::find($id);
        $deleteChantier->delete();
        return view('contents.chantier.chantierDelete', ['id' => $id]);
    }
}
}
