<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use App\Models\Construction;
use Illuminate\Http\Request;

class ConstructionController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $agences = Agence::all();

        return view('contents.chantier.addChantier', ['agences' => $agences]);
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteChantier = Construction::find($id);
        $deleteChantier->delete();

        return view('contents.chantier.chantierDelete', ['id' => $id]);
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editChantier = Construction::find($id);
        $agences      = Agence::all();

        return view('contents.chantier.editChantier', ['editChantier' => $editChantier, 'agences' => $agences]);
    }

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

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newChantier               = new Construction();
        $newChantier->agence       = $request->input('agence');
        $newChantier->localisation = $request->input('localisation');
        $newChantier->latitude     = $request->input('latitude');
        $newChantier->longitude    = $request->input('longitude');
        $newChantier->save();

        return view('contents.chantier.addedChantier', ['newChantier' => $newChantier]);
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateChantier               = Construction::find($id);
        $updateChantier->agence       = $request->input('agence');
        $updateChantier->localisation = $request->input('localisation');
        $updateChantier->latitude     = $request->input('latitude');
        $updateChantier->longitude    = $request->input('longitude');
        $updateChantier->save();

        return view('contents.chantier.editedChantier', ['updateChantier' => $updateChantier]);
    }
}
