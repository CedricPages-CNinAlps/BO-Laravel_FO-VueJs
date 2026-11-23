<?php

namespace App\Http\Controllers;

use App\Models\Picture;
use App\Models\Pillar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PillarController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $images = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);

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
        $images = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);

        return view('contents.pillar.editPillar', compact('editPillar', 'images', 'directories'));
    }

    // Méthode pour appeler la page de vue du lecteur
    public function view($id)
    {
        $showPillar = Pillar::findOrFail($id);

        return view('contents.pillar.showPillar', compact('showPillar'));
    }

    public function index()
    {
        $pillars = Pillar::where('visibility', 'on')->get(); // C7 : seuls les éléments en ligne sont publics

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

        $optionVisibilityList = ['on','null'];
        $optionVisibility = [];

        foreach ($optionVisibilityList as $v) {
            switch ($v) {
                case 'on':
                    $optionVisibility[$v] = 'En ligne';
                    break;
                case 'null':
                    $optionVisibility[$v] = 'Hors ligne';
                    break;
            }
        }

        $countPillars = Pillar::count();

        return view('contents.pillar.managePillars', compact('pillars', 'query', 'optionVisibility', 'countPillars'))
            ->with('i', (request()->input('page', 1) - 1) * 5);

    }

    public function added(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'img'         => 'required|string|max:191',
            'alt'         => 'required|string|max:191',
        ]);

        $newPillar = new Pillar();
        $newPillar->visibility = 'null';
        $newPillar->name = $request->input('name');
        $newPillar->description = $request->input('description');
        $newPillar->img = $request->input('img');
        $newPillar->alt = $request->input('alt');
        $newPillar->save();

        return view('contents.pillar.addedPillar', compact('newPillar'));
    }

    // Méthode montrant l'ajout
    public function show(Request $request, Pillar $pillar)
    {
        $pillar->update($request->except(['_token']));
        return redirect()->route('Pillars-manage');
    }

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
        $updatePillar->visibility = $updatePillar->visibility;
        $updatePillar->name = $request->input('name');
        $updatePillar->description = $request->input('description');
        $updatePillar->img = $request->input('img');
        $updatePillar->alt = $request->input('alt');
        $updatePillar->save();

        return view('contents.pillar.editedPillar', compact('updatePillar'));
    }

    public function manageUpdate(Request $request, $id)
    {
        $request->validate([
            'visibility' => 'required|in:on,null',
        ]);

        $updatePillar = Pillar::findOrFail($id);
        $updatePillar->visibility = $request->input('visibility');
        $updatePillar->save();

        return redirect()->route('pillars-manage');
    }

}
