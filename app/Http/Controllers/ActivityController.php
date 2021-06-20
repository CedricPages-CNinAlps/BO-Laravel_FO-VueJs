<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityController extends Controller
{

    public function index()
    {
        $activities = Activity::all();
        return response()->json($activities);
    }

    // Méthode pour le back-office
    public function manageActivities()
    {
        $activities = Activity::all();
        return view('contents.activity.manageActivities', ['activities' => $activities]);
    }

    // Méthode pour appeler la page d'ajout
    public function create()
    {
        return view('contents.activity.addActivity');
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newActivity = new Activity;
        $newActivity->name = $request->input('name');
        $newActivity->description = $request->input('description');
        $newActivity->save();
        return view('contents.activity.addedActivity', ['newActivity' => $newActivity]);
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editActivity = Activity::find($id);
        return view('contents.activity.editActivity', ['editActivity' => $editActivity]);
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateActivity = Activity::find($id);
        $updateActivity->name = $request->input('name');
        $updateActivity->description = $request->input('description');
        $updateActivity->save();
        return view('contents.activity.editedActivity', ['updateActivity' => $updateActivity]);
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteActivity = Activity::find($id);
        $deleteActivity->delete();
        return view('contents.activity.activityDelete', ['id' => $id]);
    }
}
