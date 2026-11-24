<?php

namespace App\Http\Controllers;

use App\Support\Visibility;
use App\Support\ImportFolders;
use App\Models\Employee;

//use App\Models\Image;
use App\Models\Picture;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $images = Picture::forPicker(['teams'])->get();
        $directories = ImportFolders::names();

        return view('contents.team.addTeam', compact('directories', 'images'));
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteTeam = Team::findOrFail($id);
        $deleteTeam->delete();

        return view('contents.team.teamDelete', compact('id'));
    }

    public function destroyEmployee($id)
    {
        $deleteEmployee = Employee::findOrFail($id);
        $deleteEmployee->delete();

        return redirect()->route('teams-manage');
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editTeam = Team::findOrFail($id);
        $images = Picture::forPicker(['teams'], $editTeam->only(['img']))->get();
        $directories = ImportFolders::names();

        return view('contents.team.editTeam', compact('editTeam', 'directories', 'images'));
    }

    public function index()
    {
        $teams = Team::visible()->get(); // C7 : seuls les éléments en ligne sont publics

        return response()->json($teams);
    }

    // Méthode pour le back-office
    public function manageTeams(Request $request)
    {
        $query = $request->all();

        $teams = Team::orderBy('name', 'asc')
            ->when($request->queryName, function ($query, $queryName) {
                return $query->where('name', 'like', '%' . $queryName . '%');
            })
            ->when($request->queryVisibility, function ($query, $queryVisibility) {
                return $query->where('visibility', 'like', '%' . $queryVisibility . '%');
            })
            ->paginate(2);

        $optionVisibility = Visibility::LABELS;

        $employees = Employee::all();
        $countTeams = Team::count();
        $countEmployees = Employee::count();

        return view('contents.team.manageTeams', compact('teams', 'employees', 'query', 'optionVisibility', 'countTeams', 'countEmployees'))
            ->with('i', (request()->input('page', 1) - 1) * 2);
    }

    // Méthode montrant l'ajout
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'img'  => 'nullable|string|max:255',
            'alt'  => 'nullable|string|max:255',
        ]);

        $newTeam = new Team();
        $newTeam->visibility = Visibility::OFF;
        $newTeam->name = $request->input('name');
        $newTeam->img = $request->input('img');
        $newTeam->alt = $request->input('alt');
        $newTeam->save();

        return view('contents.team.addedTeam', compact('newTeam'));
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'img'  => 'nullable|string|max:255',
            'alt'  => 'nullable|string|max:255',
        ]);

        $updateTeam = Team::findOrFail($id);
        $updateTeam->name = $request->input('name');
        $updateTeam->img = $request->input('img');
        $updateTeam->alt = $request->input('alt');
        $updateTeam->save();

        return view('contents.team.editedTeam', compact('updateTeam'));
    }

    public function manageUpdate(Request $request, $id)
    {
        $this->toggleVisibility($request, Team::class, $id);

        return redirect()->route('teams-manage');
    }
}
