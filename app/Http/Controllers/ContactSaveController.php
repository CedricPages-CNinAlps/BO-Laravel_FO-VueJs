<?php

namespace App\Http\Controllers;

use App\Models\ContactSave;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;

class ContactSaveController extends Controller
{
    public function index(): JsonResponse
    {
        $contactsSaved = ContactSave::all();
        return response()->json($contactsSaved);
    }

    public function manageContactsSaved(Request $request)
    {
        $query = $request->all();

        $users = User::all();
        $archives = ContactSave::orderBy('id','desc')
            ->when($request->queryCompany, function ($query, $queryCompany) {
                return $query->where('company', 'like', '%'.$queryCompany.'%');
            })
            ->when($request->queryName, function ($query, $queryName) {
                return $query->where('firstname', 'like', '%'.$queryName.'%')
                    ->orWhere('lastname', 'like', '%'.$queryName.'%');
            })
            ->when($request->queryMail, function ($query, $queryMail) {
                return $query->where('email', 'like', '%'.$queryMail.'%');
            })
            ->when($request->queryDestinataire, function ($query, $queryDestinataire) {
                return $query->where('agences', 'like', '%'.$queryDestinataire.'%');
            })
            ->when($request->queryMessage, function ($query, $queryMessage) {
                return $query->where('message', 'like', '%'.$queryMessage.'%');
            })
            ->when($request->queryObjet, function ($query, $queryObjet) {
                return $query
                    ->where('affirmation','like', '%'.$queryObjet.'%')
                    ->orWhere('subject','like', '%'.$queryObjet.'%');
            })->paginate(10);

        $RHArchives = ContactSave::orderBy('id','desc')
            ->where('service', 'like', 'Recrutement')
            ->when($request->queryCompany, function ($query, $queryCompany) {
                return $query->where('company', 'like', '%'.$queryCompany.'%');
            })
            ->when($request->queryName, function ($query, $queryName) {
                return $query->where('firstname', 'like', '%'.$queryName.'%')
                    ->orWhere('lastname', 'like', '%'.$queryName.'%');
            })
            ->when($request->queryMail, function ($query, $queryMail) {
                return $query->where('email', 'like', '%'.$queryMail.'%');
            })
            ->when($request->queryDestinataire, function ($query, $queryDestinataire) {
                return $query->where('agences', 'like', '%'.$queryDestinataire.'%');
            })
            ->when($request->queryMessage, function ($query, $queryMessage) {
                return $query->where('message', 'like', '%'.$queryMessage.'%');
            })
            ->when($request->queryObjet, function ($query, $queryObjet) {
                return $query
                    ->where('affirmation','like', '%'.$queryObjet.'%')
                    ->orWhere('subject','like', '%'.$queryObjet.'%');
            })->paginate(10);

        $countArchive = ContactSave::count();
        $countRHArchive = ContactSave::where('service', 'like', 'Recrutement')->count();

        return view('contents.contactsSave.manageContactsSaved', compact('archives', 'RHArchives', 'countArchive', 'countRHArchive', 'users', 'query'))
            ->with('i', (request()->input('page', 1) - 1) * 10);
    }

    public function create(Request $request): JsonResponse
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
            //            'filename' => 'string',
        ]);

//        $newContactSave = new ContactSave();
//        $newContactSave->company = $request->input('company');
//        $newContactSave->gender = $request->input('gender');
//        $newContactSave->firstname = $request->input('firstname');
//        $newContactSave->lastname = $request->input('lastname');
//        $newContactSave->email = $request->input('email');
//        $newContactSave->mobilePhone = $request->input('mobilePhone');
//        $newContactSave->agences = $request->input('agences');
//        $newContactSave->service = $request->input('service');
//        $newContactSave->affirmation = $request->input('affirmation');
//        $newContactSave->subject = $request->input('subject');
//        $newContactSave->message = $request->input('message');
//        $newContactSave->filename = config('app.url') . '/uploads/filereceived/' . $request->input('filename');
//        $newContactSave-> save();

        return response()->json(
            [
                'success' => true,
                'comeback' => 'Form is saved'
            ]
        );
    }

    public function show($id)
    {
        $users = User::all();
        $showArchive = ContactSave::findOrFail($id);
        return view('contents.contactsSave.showContactSave', compact('showArchive','users'));
    }

    public function file($id)
    {
        $contact = ContactSave::findOrFail($id);
        abort_if($contact->filename === null, 404);

        $name = basename($contact->filename);
        $path = Storage::disk('local')->path('filereceived/' . $name);
        if (! is_file($path)) {
            // Anciens envois : restés dans public/uploads/filereceived (URL complète en base).
            $path = public_path('uploads/filereceived/' . $name);
        }
        abort_unless(is_file($path), 404);

        // Type imposé d'après l'extension (pas d'après le contenu) : un faux .pdf contenant du HTML ne s'exécute pas.
        $types = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (isset($types[$ext])) {
            return response()->file($path, ['Content-Type' => $types[$ext], 'X-Content-Type-Options' => 'nosniff']);
        }

        return response()->download($path);
    }

    public function destroy($id)
    {
        $deleteContactSave = ContactSave::findOrFail($id);
        $deleteContactSave->delete();

        return redirect()->route('archives-manage', compact('id'));
    }
}
