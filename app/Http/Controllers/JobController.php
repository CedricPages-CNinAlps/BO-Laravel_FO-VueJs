<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{

    public function index()
    {
        $jobs = Job::where('visibility', 'on')->get(); // C7 : seuls les éléments en ligne sont publics
        return response()->json($jobs);
    }

    public function manageJobsOffer(Request $request)
    {
        $query = $request->all();

        $jobsOffer = Job::orderBy('id', 'desc')
            ->when($request->queryRefOffer, function ($query, $queryRefOffer) {
                return $query->where('refoffer', 'like', '%' . $queryRefOffer . '%');
            })
            ->when($request->queryAbstract, function ($query, $queryAbstract) {
                return $query->where('abstract', 'like', '%' . $queryAbstract . '%');
            })
            ->when($request->queryDescription, function ($query, $queryDescription) {
                return $query->where('description', 'like', '%' . $queryDescription . '%');
            })
            ->when($request->queryAgency, function ($query, $queryAgency) {
                return $query->where('agency', 'like', '%' . $queryAgency . '%');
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

        $countJobsOffer = Job::count();
        return view('contents.jobOffer.manageJobsOffer', compact('jobsOffer', 'query', 'optionVisibility', 'countJobsOffer'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function manageUpdate(Request $request, $id)
    {
        $request->validate([
            'visibility' => 'required|in:on,null',
        ]);

        $updateJob = Job::findOrFail($id);
        $updateJob->visibility = $request->input('visibility');
        $updateJob->save();
        return redirect()->route('jobs-manage');
    }

    public function create()
    {
        $Job = Job::all();
        return view('contents.jobOffer.addJob', compact('Job'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'          => 'required|string',
            'agency'         => 'required|string|max:191',
            'localisation'   => 'required|string|max:191',
            'salary'         => 'nullable|string',
            'contract'       => 'nullable|string',
            'jobtype'        => 'nullable|string',
            'workperiods'    => 'nullable|string',
            'abstract'       => 'required|string',
            'description'    => 'required|string',
            'qualifications' => 'nullable|string',
            'advantage'      => 'nullable|string',
        ]);

        $newJob = new Job();
        $newJob->visibility = 'null';
        $newJob->refoffer = 'MO-'.date('dmYis');
        $newJob->title = $request->input('title');
        $newJob->agency = $request->input('agency');
        $newJob->localisation = $request->input('localisation');
        $newJob->salary = $request->input('salary');
        $newJob->contract = $request->input('contract');
        $newJob->jobtype = $request->input('jobtype');
        $newJob->workperiods = $request->input('workperiods');
        $newJob->abstract = $request->input('abstract');
        $newJob->description = $request->input('description');
        $newJob->qualifications = $request->input('qualifications');
        $newJob->advantage = $request->input('advantage');
        $newJob->save();

        return redirect()->route('jobs-manage');

//        return view('contents.jobOffer.addedJob', compact('newJob'));
    }

    public function show($id)
    {
        $showJob = Job::findOrFail($id);
        return view('contents.jobOffer.showJob', compact('showJob'));
    }

    public function edit($id)
    {
        $editJob = Job::findOrFail($id);
        return view('contents.jobOffer.editJob', compact('editJob'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'          => 'required|string',
            'agency'         => 'required|string|max:191',
            'localisation'   => 'required|string|max:191',
            'salary'         => 'nullable|string',
            'contract'       => 'nullable|string',
            'jobtype'        => 'nullable|string',
            'workperiods'    => 'nullable|string',
            'abstract'       => 'required|string',
            'description'    => 'required|string',
            'qualifications' => 'nullable|string',
            'advantage'      => 'nullable|string',
        ]);

        $updateJob = Job::findOrFail($id);
        $updateJob->visibility = $updateJob->visibility;
        $updateJob->refoffer = $updateJob->refoffer;
        $updateJob->title = $request->input('title');
        $updateJob->agency = $request->input('agency');
        $updateJob->localisation = $request->input('localisation');
        $updateJob->salary = $request->input('salary');
        $updateJob->contract = $request->input('contract');
        $updateJob->jobtype = $request->input('jobtype');
        $updateJob->workperiods = $request->input('workperiods');
        $updateJob->abstract = $request->input('abstract');
        $updateJob->description = $request->input('description');
        $updateJob->qualifications = $request->input('qualifications');
        $updateJob->advantage = $request->input('advantage');
        $updateJob->save();

        return redirect()->route('jobs-manage');

//        return view('contents.jobOffer.editedJob', compact('updateJob'));
    }

    public function destroy($id)
    {
        $deleteJob = Job::findOrFail($id);
        $deleteJob->delete();
        return redirect()->route('jobs-manage', compact('id'));
    }
}
