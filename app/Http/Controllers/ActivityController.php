<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $activityAdd = Activity::draft();
        return view('contents.activity.addActivity', compact( 'activityAdd'));
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteActivity = Activity::find($id);
        $deleteActivity->delete();

        return view('contents.activity.activityDelete', ['id' => $id]);
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editActivity = Activity::find($id);

        return view('contents.activity.editActivity', ['editActivity' => $editActivity]);
    }

    public function index()
    {
        $activities = Activity::all();

        return response()->json($activities);
    }

    // Méthode pour le back-office
    public function manageActivities(Request $request)
    {
        $query = $request->all();

        $activities = Activity::orderBy('id','asc')
            ->when($request->queryName, function ($query, $queryName) {
                return $query->where('name', 'like', '%'.$queryName.'%');
            })
            ->when($request->queryDescription, function ($query, $queryDescription) {
                return $query->where('description', 'like', '%'.$queryDescription.'%');
            })
            ->paginate(5);

        $countActivities = Activity::count();

        return view('contents.activity.manageActivities', compact('activities', 'query', 'countActivities'))
            ->with('i', (request()->input('page', 1) - 1) * 5);

    }

    // Méthode montrant l'ajout
    public function show(Request $request, Activity $activity)
    {
//        $newActivity              = new Activity();
//        $newActivity->name        = $request->input('name');
//        $newActivity->description = $request->input('description');
//        $newActivity->save();
//
//        return view('contents.activity.addedActivity',  compact('newActivity'));
        $activity->update($request->except(['_token']));
        return redirect()->route('activity-manage');

    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateActivity              = Activity::find($id);
        $updateActivity->name        = $request->input('name');
        $updateActivity->description = $request->input('description');
        $updateActivity->save();

        return view('contents.activity.editedActivity',  compact('updateActivity'));
    }
}
