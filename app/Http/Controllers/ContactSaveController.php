<?php

namespace App\Http\Controllers;

use App\Models\ContactSave;
use Illuminate\Http\Request;

class ContactSaveController extends Controller
{
    public function index()
    {
        $contactsSaved = ContactSave::all();
        return response()->json($contactsSaved);
    }

    public function manageContactsSaved(Request $request)
    {
        $archives = ContactSave::orderBy('id','asc')
            ->when($request->queryCompany, function ($query, $queryCompany) {
                return $query->where('company', 'like', '%'.$queryCompany.'%');
            })
            ->when($request->queryFirstName, function ($query, $queryFirstName) {
                return $query->where('firstname', 'like', '%'.$queryFirstName.'%');
            })
            ->when($request->queryLastName, function ($query, $queryLastName) {
                return $query->where('lastname', 'like', '%'.$queryLastName.'%');
            })
            ->when($request->queryMail, function ($query, $queryMail) {
                return $query->where('email', 'like', '%'.$queryMail.'%');
            })
            ->paginate(5);

        $countArchive = ContactSave::count();
        return view('contents.contactsSave.manageContactsSaved', compact('archives', 'countArchive'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create(Request $request)
    {
        $this->validate($request, [
            'company' => 'required',
            'gender' => 'required',
            'firstname' => 'required',
            'lastname' => 'required',
            'email' => 'required|email:rfc,dns',
            'mobilePhone' => 'required',
            'agences' => 'required',
            'message' => 'required',
        ]);

        $newContactSave = new ContactSave();
        $newContactSave->company = $request->input('company');
        $newContactSave->gender = $request->input('gender');
        $newContactSave->firstname = $request->input('firstname');
        $newContactSave->lastname = $request->input('lastname');
        $newContactSave->email = $request->input('email');
        $newContactSave->mobilePhone = $request->input('mobilePhone');
        $newContactSave->agences = $request->input('agences');
        $newContactSave->service = $request->input('service');
        $newContactSave->affirmation = $request->input('affirmation');
        $newContactSave->subject = $request->input('subject');
        $newContactSave->message = $request->input('message');
        $newContactSave-> save();

        return response()->json(
            [
                'success' => true,
                'comeback' => 'Form is saved'
            ]
        );
//        return redirect()->route('contactsSaved-manage', compact('newContactSave'));
    }

    public function show($id)
    {
        $showArchive = ContactSave::find($id);
        return view('contents.contactsSave.showContactSave', compact('showArchive'));
    }

    public function destroy($id)
    {
        $deleteContactSave = ContactSave::find($id);
        $deleteContactSave->delete();

        return redirect()->route('archives-manage', compact('id'));
    }
}
