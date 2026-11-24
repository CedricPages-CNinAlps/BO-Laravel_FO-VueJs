<?php

namespace App\Http\Controllers;

use App\Support\Visibility;
use App\Support\ImportFolders;
use App\Models\Picture;
use App\Models\Pillar;
use Illuminate\Http\Request;

class PillarController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $images = Picture::forPicker(['pillars', 'other'])->get();
        $directories = ImportFolders::names();

        return view('contents.pillar.addPillar', compact('images', 'directories'));
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deletePillar = Pillar::findOrFail($id);
        $deletePillar->delete();

        return view('contents.pillar.PillarDelete', compact('id'));
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editPillar = Pillar::findOrFail($id);
        $images = Picture::forPicker(['pillars', 'other'], $editPillar->only(['img']))->get();
        $directories = ImportFolders::names();

        return view('contents.pillar.editPillar', compact('editPillar', 'images', 'directories'));
    }

    // Méthode pour appeler la page de vue du lecteur
    public function show($id)
    {
        $showPillar = Pillar::findOrFail($id);

        return view('contents.pillar.showPillar', compact('showPillar'));
    }

    public function index()
    {
        $pillars = Pillar::visible()->get(); // C7 : seuls les éléments en ligne sont publics

        return response()->json($pillars);
    }

    // Méthode pour le back-office
    public function managePillars(Request $request)
    {
        $query = $request->all();

        $pillars = Pillar::orderBy('id', 'asc')
            ->when($request->queryName, function ($query, $queryName) {
                return $query->where('name', 'like', '%' . $queryName . '%');
            })
            ->when($request->queryDescription, function ($query, $queryDescription) {
                return $query->where('description', 'like', '%' . $queryDescription . '%');
            })
            ->when($request->queryVisibility, function ($query, $queryVisibility) {
                return $query->where('visibility', 'like', '%' . $queryVisibility . '%');
            })
            ->paginate(5);

        $optionVisibility = Visibility::LABELS;

        $countPillars = Pillar::count();

        return view('contents.pillar.managePillars', compact('pillars', 'query', 'optionVisibility', 'countPillars'))
            ->with('i', (request()->input('page', 1) - 1) * 5);

    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'img'         => 'required|string|max:191',
            'alt'         => 'required|string|max:191',
        ]);

        $newPillar = new Pillar();
        $newPillar->visibility = Visibility::OFF;
        $newPillar->name = $request->input('name');
        $newPillar->description = $request->input('description');
        $newPillar->img = $request->input('img');
        $newPillar->alt = $request->input('alt');
        $newPillar->save();

        return view('contents.pillar.addedPillar', compact('newPillar'));
    }

    // Méthode montrant l'ajout
    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'img'         => 'required|string|max:191',
            'alt'         => 'required|string|max:191',
        ]);

        $updatePillar = Pillar::findOrFail($id);
        $updatePillar->name = $request->input('name');
        $updatePillar->description = $request->input('description');
        $updatePillar->img = $request->input('img');
        $updatePillar->alt = $request->input('alt');
        $updatePillar->save();

        return view('contents.pillar.editedPillar', compact('updatePillar'));
    }

    public function manageUpdate(Request $request, $id)
    {
        $this->toggleVisibility($request, Pillar::class, $id);

        return redirect()->route('pillars-manage');
    }

}
