<?php

namespace App\Http\Controllers;

use App\Models\Employee;
//use App\Models\Image;
use App\Models\Picture;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    // Méthode pour le back-officeEmployee
    public function manageEmployees(Request $request)
    {
        $query = $request->all();
        $teams        = Team::all();

        $employees = Employee::orderBy('id', 'asc')
            ->when($request->queryName, function ($query, $queryName) {
                return $query->where('first_name', 'like', '%' . $queryName . '%')
                    ->orWhere('last_name', 'like', '%' . $queryName . '%');
            })
            ->when($request->queryFunction, function ($query, $queryFunction) {
                return $query->where('function', 'like', '%' . $queryFunction . '%');
            })
            ->when($request->queryVisibility, function ($query, $queryVisibility) {
                return $query->where('visibility', 'like', '%' . $queryVisibility . '%');
            })
            ->paginate(10);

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

        $countEmployees = Employee::count();

        return view('contents.employee.manageEmployees', compact('employees', 'query', 'optionVisibility', 'countEmployees', 'teams'))
            ->with('i', (request()->input('page', 1) - 1) * 10);
    }

    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $images      = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $teams       = Team::all();

        return view('contents.employee.addEmployee', compact('teams', 'directories', 'images'));
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $images       = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $editEmployee = Employee::findOrFail($id);
        $teams        = Team::all();

        return view('contents.employee.editEmployee', compact('editEmployee', 'teams', 'directories', 'images'));
    }

    public function index()
    {
        $employees = Employee::where('visibility', 'on')->get(); // C7 : seuls les éléments en ligne sont publics

        return response()->json($employees);
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $request->validate([
            'teams_id'   => 'required|integer|exists:teams,id',
            'first_name' => 'required|string|max:45',
            'last_name'  => 'required|string|max:45',
            'function'   => 'nullable|string|max:45',
            'img'        => 'required|string|max:255',
            'alt'        => 'required|string|max:45',
        ]);

        $newEmployee             = new Employee();
        $newEmployee->teams_id   = $request->input('teams_id');
        $newEmployee->visibility = 'null';
        $newEmployee->first_name = $request->input('first_name');
        $newEmployee->last_name  = $request->input('last_name');
        $newEmployee->function   = $request->input('function');
        $newEmployee->img        = $request->input('img');
        $newEmployee->alt        = $request->input('alt');
        $newEmployee->save();

        return redirect()->route('employees-manage');
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $request->validate([
            'teams_id'   => 'required|integer|exists:teams,id',
            'first_name' => 'required|string|max:45',
            'last_name'  => 'required|string|max:45',
            'function'   => 'nullable|string|max:45',
            'img'        => 'required|string|max:255',
            'alt'        => 'required|string|max:45',
        ]);

        $updateEmployee             = Employee::findOrFail($id);
        $updateEmployee->teams_id   = $request->input('teams_id');
        $updateEmployee->visibility = $updateEmployee->visibility;
        $updateEmployee->first_name = $request->input('first_name');
        $updateEmployee->last_name  = $request->input('last_name');
        $updateEmployee->function   = $request->input('function');
        $updateEmployee->img        = $request->input('img');
        $updateEmployee->alt        = $request->input('alt');
        $updateEmployee->save();

        return redirect()->route('employees-manage');
    }

    public function manageUpdate(Request $request, $id)
    {
        $request->validate([
            'visibility' => 'required|in:on,null',
        ]);

        $updateEmployee = Employee::findOrFail($id);
        $updateEmployee->visibility = $request->input('visibility');
        $updateEmployee->save();

        return redirect()->route('employees-manage');
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteEmployee = Employee::findOrFail($id);
        $deleteEmployee->delete();
        return redirect()->route('employees-manage');
    }
}
