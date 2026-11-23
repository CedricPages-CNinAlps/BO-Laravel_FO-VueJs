<?php

namespace App\Http\Controllers;

use App\Models\ServicesContact;
use Illuminate\Http\Request;

class ServicesContactsController extends Controller
{

    public function index()
    {
        $ServicesContacts = ServicesContact::all();
        return response()->json($ServicesContacts);
    }

    public function create()
    {
        $ServicesContacts = ServicesContact::all();
        return view('contents.servicesContacts.addServicesContacts', compact('ServicesContacts'));
    }

    public function manageServicesContacts()
    {
        $ServicesContacts = ServicesContact::all();
        $countServicesContacts = ServicesContact::count();
        return view('contents.servicesContacts.manageServicesContacts', compact('ServicesContacts', 'countServicesContacts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'affirmation' => 'required|string',
        ]);

        $newServicesContacts = new ServicesContact();
        $newServicesContacts->name = $request->input('name');
        $newServicesContacts->affirmation = $request->input('affirmation');
        $newServicesContacts->save();
        return redirect()->route('servicescontacts-manage', compact('newServicesContacts'));
    }

    public function edit($id)
    {
        $editServicesContacts = ServicesContact::findOrFail($id);
        return view('contents.servicesContacts.editServicesContacts', compact('editServicesContacts'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'affirmation' => 'required|string',
        ]);

        $updateServicesContacts = ServicesContact::findOrFail($id);
        $updateServicesContacts->name = $request->input('name');
        $updateServicesContacts->affirmation = $request->input('affirmation');
        $updateServicesContacts->save();
        return redirect()->route('servicescontacts-manage', compact('updateServicesContacts'));
    }

    public function destroy($id)
    {
        $deleteServicesContacts = ServicesContact::findOrFail($id);
        $deleteServicesContacts->delete();

        return redirect()->route('servicescontacts-manage', compact('id'));
    }
}
