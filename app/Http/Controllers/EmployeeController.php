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

        $employees = Employee::orderBy('first_name', 'asc')
            ->when($request->queryFirstName, function ($query, $queryFirstName) {
                return $query->where('first_name', 'like', '%' . $queryFirstName . '%');
            })
            ->when($request->queryLastName, function ($query, $queryLastName) {
                return $query->where('last_name', 'like', '%' . $queryLastName . '%');
            })
            ->when($request->queryFunction, function ($query, $queryFunction) {
                return $query->where('function', 'like', '%' . $queryFunction . '%');
            })
            ->paginate(10);

        $countEmployees = Employee::count();

        return view('contents.employee.manageEmployees', compact('employees', 'query', 'countEmployees'))
            ->with('i', (request()->input('page', 1) - 1) * 10);
    }

    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $images      = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $teams       = Team::all();

        return view('contents.employee.addEmployee', ['teams' => $teams, 'directories' => $directories, 'images' => $images]);
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $images       = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $editEmployee = Employee::find($id);
        $teams        = Team::all();

        return view('contents.employee.editEmployee', ['editEmployee' => $editEmployee, 'teams' => $teams, 'directories' => $directories, 'images' => $images]);
    }

    public function index()
    {
        $employees = Employee::all();

        return response()->json($employees);
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newEmployee             = new Employee();
        $newEmployee->teams_id   = $request->input('teams_id');
        $newEmployee->first_name = $request->input('first_name');
        $newEmployee->last_name  = $request->input('last_name');
        $newEmployee->function   = $request->input('function');
        $newEmployee->img        = $request->input('img');
        $newEmployee->alt        = $request->input('alt');
        $newEmployee->save();

        return redirect()->route('teams-manage');
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateEmployee             = Employee::find($id);
        $updateEmployee->teams_id   = $request->input('teams_id');
        $updateEmployee->first_name = $request->input('first_name');
        $updateEmployee->last_name  = $request->input('last_name');
        $updateEmployee->function   = $request->input('function');
        $updateEmployee->img        = $request->input('img');
        $updateEmployee->alt        = $request->input('alt');
        $updateEmployee->save();

        return redirect()->route('teams-manage');
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteEmployee = Employee::find($id);
        $deleteEmployee->delete();
        return redirect()->route('teams-manage');
    }
}
