<?php

namespace App\Http\Controllers;

use App\Models\PageLegale;
use Illuminate\Http\Request;

/** Refonte-BO (B3) : pages légales (CGU, CGV) modifiables dans le BO. */
class PageLegaleController extends Controller
{
    /** Site public : une page par son adresse. */
    public function show(string $slug)
    {
        return response()->json(PageLegale::where('slug', $slug)->firstOrFail(['titre', 'en_vigueur', 'pdf', 'contenu']));
    }

    public function index()
    {
        return view('contents.legales.manageLegales', ['pages' => PageLegale::orderBy('id')->get()]);
    }

    public function edit($id)
    {
        return view('contents.legales.editLegale', ['page' => PageLegale::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $page = PageLegale::findOrFail($id);
        $donnees = $request->validate([
            'titre' => 'required|string|max:255',
            'en_vigueur' => 'required|string|max:60',
            'contenu' => 'required|string|max:200000',
            'pdf' => 'nullable|file|mimes:pdf|max:10240',
            'retirer_pdf' => 'nullable|boolean',
        ]);
        $page->fill($donnees);

        if ($request->hasFile('pdf')) {
            // Nom fixe tiré de l'adresse de la page (jamais du client) ; même dossier que les anciens PDF.
            $request->file('pdf')->move(public_path('cgv'), $page->slug . '.pdf');
            $page->pdf = '/cgv/' . $page->slug . '.pdf';
        } elseif ($request->boolean('retirer_pdf')) {
            $page->pdf = null;
        }
        $page->save();

        return redirect()->route('legales-manage')->with('success', '« ' . $page->titre . ' » enregistrée : en ligne sur le site.');
    }
}
