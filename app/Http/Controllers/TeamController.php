<?php

namespace App\Http\Controllers;

use App\Models\Employee;

//use App\Models\Image;
use App\Models\Picture;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $images = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);

        return view('contents.team.addTeam', compact('directories', 'images'));
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteTeam = Team::find($id);
        $deleteTeam->delete();

        return view('contents.team.teamDelete', compact('id'));
    }

    public function destroyEmployee($id)
    {
        $deleteEmployee = Employee::find($id);
        $deleteEmployee->delete();

        return redirect()->route('teams-manage');
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $images = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $editTeam = Team::find($id);

        return view('contents.team.editTeam', compact('editTeam', 'directories', 'images'));
    }

    public function index()
    {
        $teams = Team::all();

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
            ->paginate(2);

        $employees = Employee::all();

        $countTeams = Team::count();
        $countEmployees = Employee::count();

        return view('contents.team.manageTeams', compact('teams', 'employees', 'query', 'countTeams', 'countEmployees'))
            ->with('i', (request()->input('page', 1) - 1) * 2);
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newTeam = new Team();
        $newTeam->name = $request->input('name');
        $newTeam->img = $request->input('img');
        $newTeam->alt = $request->input('alt');
        $newTeam->save();

        return view('contents.team.addedTeam', compact('newTeam'));
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateTeam = Team::find($id);
        $updateTeam->name = $request->input('name');
        $updateTeam->img = $request->input('img');
        $updateTeam->alt = $request->input('alt');
        $updateTeam->save();

        return view('contents.team.editedTeam', compact('updateTeam'));
    }
}
