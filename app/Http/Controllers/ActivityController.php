<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Picture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
//        $activityAdd = Activity::draft();
        $images = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);

//        return view('contents.activity.addActivity', compact('activityAdd', 'images', 'directories'));
        return view('contents.activity.addActivity', compact('images', 'directories'));
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteActivity = Activity::findOrFail($id);
        $deleteActivity->delete();

        return view('contents.activity.activityDelete', compact('id'));
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editActivity = Activity::findOrFail($id);
        $images = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);

        return view('contents.activity.editActivity', compact('editActivity', 'images', 'directories'));
    }

    // Méthode pour appeler la page de vue du lecteur
    public function view($id)
    {
        $showActivity = Activity::findOrFail($id);

        return view('contents.activity.showActivity', compact('showActivity'));
    }

    public function index()
    {
        $activities = Activity::where('visibility', 'on')->get(); // C7 : seuls les éléments en ligne sont publics

        return response()->json($activities);
    }

    // Méthode pour le back-office
    public function manageActivities(Request $request)
    {
        $query = $request->all();

        $activities = Activity::orderBy('id', 'asc')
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

        $countActivities = Activity::count();

        return view('contents.activity.manageActivities', compact('activities', 'query', 'optionVisibility', 'countActivities'))
            ->with('i', (request()->input('page', 1) - 1) * 5);

    }

    public function added(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'img'         => 'required|string|max:256',
            'alt'         => 'required|string|max:256',
            'homeName'    => 'nullable|string|max:256',
            'homeImg'     => 'nullable|string|max:256',
            'homeAlt'     => 'nullable|string|max:256',
        ]);

        $newActivity = new Activity();
        $newActivity->visibility = 'null';
        $newActivity->name = $request->input('name');
        $newActivity->description = $request->input('description');
        $newActivity->img = $request->input('img');
        $newActivity->alt = $request->input('alt');
        $newActivity->homeName = $request->input('homeName');
        $newActivity->homeImg = $request->input('homeImg');
        $newActivity->homeAlt = $request->input('homeAlt');
        $newActivity->save();

        return view('contents.activity.addedActivity', compact('newActivity'));
    }

    // Méthode montrant l'ajout
    public function show(Request $request, Activity $activity)
    {
        $activity->update($request->except(['_token']));
//        $newActivity->img = $request->input('img');
//        $newActivity->alt = $request->input('alt');
        return redirect()->route('activity-manage');
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'img'         => 'required|string|max:256',
            'alt'         => 'required|string|max:256',
            'homeName'    => 'nullable|string|max:256',
            'homeImg'     => 'nullable|string|max:256',
            'homeAlt'     => 'nullable|string|max:256',
        ]);

        $updateActivity = Activity::findOrFail($id);
        $updateActivity->visibility = $updateActivity->visibility;
        $updateActivity->name = $request->input('name');
        $updateActivity->description = $request->input('description');
        $updateActivity->img = $request->input('img');
        $updateActivity->alt = $request->input('alt');
        $updateActivity->homeName = $request->input('homeName');
        $updateActivity->homeImg = $request->input('homeImg');
        $updateActivity->homeAlt = $request->input('homeAlt');
        $updateActivity->save();

        return view('contents.activity.editedActivity', compact('updateActivity'));
    }

    public function manageUpdate(Request $request, $id)
    {
        $request->validate([
            'visibility' => 'required|in:on,null',
        ]);

        $updateActivity = Activity::findOrFail($id);
        $updateActivity->visibility = $request->input('visibility');
        $updateActivity->save();

        return redirect()->route('activity-manage');
    }

}
