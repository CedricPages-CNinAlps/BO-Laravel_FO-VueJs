<?php

namespace App\Http\Controllers;

use App\Models\ContactSave;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        $archives = $this->filtrer($request, ContactSave::visiblePour(Auth::user()))->paginate(10);
        $RHArchives = $this->filtrer($request, ContactSave::visiblePour(Auth::user())->where('service', 'Recrutement'))->paginate(10);

        $countArchive = ContactSave::visiblePour(Auth::user())->count();
        $countRHArchive = ContactSave::visiblePour(Auth::user())->where('service', 'Recrutement')->count();

        return view('contents.contactsSave.manageContactsSaved', compact('archives', 'RHArchives', 'countArchive', 'countRHArchive', 'users', 'query'))
            ->with('i', (request()->input('page', 1) - 1) * 10);
    }

    /** Filtres de la liste ; les « ou » sont entre parenthèses pour ne pas annuler les autres filtres (S11). */
    private function filtrer(Request $request, Builder $requete): Builder
    {
        return $requete->orderBy('id', 'desc')
            ->when($request->queryCompany, fn ($q, $v) => $q->where('company', 'like', '%' . $v . '%'))
            ->when($request->queryName, fn ($q, $v) => $q->where(fn ($q) => $q->where('firstname', 'like', '%' . $v . '%')->orWhere('lastname', 'like', '%' . $v . '%')))
            ->when($request->queryMail, fn ($q, $v) => $q->where('email', 'like', '%' . $v . '%'))
            ->when($request->queryDestinataire, fn ($q, $v) => $q->where('agences', 'like', '%' . $v . '%'))
            ->when($request->queryMessage, fn ($q, $v) => $q->where('message', 'like', '%' . $v . '%'))
            ->when($request->queryObjet, fn ($q, $v) => $q->where(fn ($q) => $q->where('affirmation', 'like', '%' . $v . '%')->orWhere('subject', 'like', '%' . $v . '%')));
    }

    /** Refonte-BO (B6) : export CSV (Excel) des messages visibles, avec les filtres de la liste. */
    public function export(Request $request)
    {
        $colonnes = ['created_at' => 'Reçu le', 'company' => 'Société', 'gender' => 'Civilité', 'firstname' => 'Prénom', 'lastname' => 'Nom',
            'email' => 'Email', 'mobilePhone' => 'Téléphone', 'agences' => 'Agence', 'service' => 'Service', 'affirmation' => 'Motif',
            'subject' => 'Objet', 'message' => 'Message'];
        $messages = $this->filtrer($request, ContactSave::visiblePour(Auth::user()))->get(array_keys($colonnes));

        return response()->streamDownload(function () use ($messages, $colonnes) {
            $sortie = fopen('php://output', 'w');
            fwrite($sortie, "\xEF\xBB\xBF"); // BOM : accents lus correctement par Excel
            fputcsv($sortie, array_values($colonnes), ';');
            foreach ($messages as $m) {
                // « = + - @ » en tête de cellule : Excel l'exécuterait comme une formule (injection CSV)
                fputcsv($sortie, array_map(fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : $v, array_values($m->only(array_keys($colonnes)))), ';');
            }
            fclose($sortie);
        }, 'messages-recus-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function show($id)
    {
        $users = User::all();
        $showArchive = ContactSave::visiblePour(Auth::user())->findOrFail($id);
        return view('contents.contactsSave.showContactSave', compact('showArchive','users'));
    }

    public function file($id)
    {
        $contact = ContactSave::visiblePour(Auth::user())->findOrFail($id);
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
