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

        return view('contents.chantier.addChantier', compact('agences'));
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteChantier = Construction::findOrFail($id);
        $deleteChantier->delete();

        return view('contents.chantier.chantierDelete', compact('id'));
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editChantier = Construction::findOrFail($id);
        $agences      = Agence::all();

        return view('contents.chantier.editChantier', compact('editChantier', 'agences'));
    }

    public function index()
    {
        $chantiers = Construction::all();

        return response()->json($chantiers);
    }

    // Méthode pour le back-office
    public function manageChantiers(Request $request)
    {
        $query = $request->all();

        $chantiers = Construction::orderBy('id','asc')
            ->when($request->queryAgence, function ($query, $queryAgence) {
                return $query->where('agence', 'like', '%'.$queryAgence.'%');
            })
            ->when($request->queryLocalisation, function ($query, $queryLocalisation) {
                return $query->where('localisation', 'like', '%'.$queryLocalisation.'%');
            })
            ->paginate(25);

        $directoriesListAgences = ['AMN','AMS','AME', 'Groupe Démo'];
        $directoriesAgences = [];
        foreach ($directoriesListAgences as $v){
            $directoriesAgences[$v] = $v;
        }

        $countConstructions = Construction::count();

        return view('contents.chantier.manageChantiers', compact('chantiers', 'directoriesAgences', 'query', 'countConstructions'))
            ->with('i', (request()->input('page', 1) - 1) * 25);
    }

    // Méthode montrant l'ajout
    public function store(Request $request)
    {
        $request->validate([
            'agence'       => 'nullable|string|max:45',
            'localisation' => 'required|string|max:255',
            'latitude'     => 'required|numeric|between:-90,90',
            'longitude'    => 'required|numeric|between:-180,180',
        ]);

        $newChantier               = new Construction();
        $newChantier->agence       = $request->input('agence');
        $newChantier->localisation = $request->input('localisation');
        $newChantier->latitude     = $request->input('latitude');
        $newChantier->longitude    = $request->input('longitude');
        $newChantier->save();

        return view('contents.chantier.addedChantier', compact('newChantier'));
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $request->validate([
            'agence'       => 'nullable|string|max:45',
            'localisation' => 'required|string|max:255',
            'latitude'     => 'required|numeric|between:-90,90',
            'longitude'    => 'required|numeric|between:-180,180',
        ]);

        $updateChantier               = Construction::findOrFail($id);
        $updateChantier->agence       = $request->input('agence');
        $updateChantier->localisation = $request->input('localisation');
        $updateChantier->latitude     = $request->input('latitude');
        $updateChantier->longitude    = $request->input('longitude');
        $updateChantier->save();

        return view('contents.chantier.editedChantier', compact('updateChantier'));
    }
}
