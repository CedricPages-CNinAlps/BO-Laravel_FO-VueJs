<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Team;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{

    public function index()
    {
        $employees = Employee::all();
        return response()->json($employees);
    }

//    public function index2()
//    {
//        $employees = DB::table('employees')
//            ->join('teams', 'employees.teams_id', '=', 'teams.id')
//            ->select('employees.*', 'teams.id')
//            ->get();
//        return response()->json($employees);
//    }

    // Méthode pour le back-officeEmployee
    public function manageEmployees()
    {
        $employees = Employee::all();
        return view('contents.employee.manageEmployees', ['employees' => $employees]);
    }

    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $teams = Team::all();
        return view('contents.employee.addEmployee', ['teams' => $teams]);
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newEmployee = new Employee;
        $newEmployee->teams_id = $request->input('teams_id');
        $newEmployee->first_name = $request->input('first_name');
        $newEmployee->last_name = $request->input('last_name');
        $newEmployee->function = $request->input('function');
        $newEmployee->img = $request->input('img');
        $newEmployee->alt = $request->input('alt');
        $newEmployee->save();
        return view('contents.employee.addedEmployee', ['newEmployee' => $newEmployee]);
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editEmployee = Employee::find($id);
        $teams = Team::all();
        return view('contents.employee.editEmployee', ['editEmployee' => $editEmployee], ['teams' => $teams]);
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateEmployee = Employee::find($id);
        $updateEmployee->teams_id = $request->input('teams_id');
        $updateEmployee->first_name = $request->input('first_name');
        $updateEmployee->last_name = $request->input('last_name');
        $updateEmployee->function = $request->input('function');
        $updateEmployee->img = $request->input('img');
        $updateEmployee->alt = $request->input('alt');
        $updateEmployee->save();
        return view('contents.employee.editedEmployee', ['updateEmployee' => $updateEmployee]);
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteEmployee = Employee::find($id);
        $deleteEmployee->delete();
        return view('contents.employee.employeeDelete', ['id' => $id]);
    }
}
