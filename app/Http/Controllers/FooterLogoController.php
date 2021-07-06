<?php

namespace App\Http\Controllers;

use App\Models\FooterLogo;
use Illuminate\Http\Request;

class FooterLogoController extends Controller
{

    public function index()
    {
        $footerLogosList = FooterLogo::all();
        return response()->json($footerLogosList);
    }

    // Méthode pour le back-office
    public function managefooterLogosList()
    {
        $footerLogosList = FooterLogo::all();
        return view('contents.footer.manageFooterLogosList', ['footerLogosList' => $footerLogosList]);
    }

    // Méthode pour appeler la page d'ajout
    public function create()
    {
        return view('contents.footer.addFooterLogo');
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newFooterLogo = new FooterLogo;
        $newFooterLogo->name = $request->input('name');
        $newFooterLogo->description = $request->input('description');
        $newFooterLogo->save();
        return view('contents.footer.addedFooterLogo', ['newFooterLogo' => $newFooterLogo]);
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editFooterLogo = FooterLogo::find($id);
        return view('contents.footer.editFooterLogo', ['editFooterLogo' => $editFooterLogo]);
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateFooterLogo = FooterLogo::find($id);
        $updateFooterLogo->name = $request->input('name');
        $updateFooterLogo->description = $request->input('description');
        $updateFooterLogo->save();
        return view('contents.footer.editedFooterLogo', ['updateFooterLogo' => $updateFooterLogo]);
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteFooterLogo = FooterLogo::find($id);
        $deleteFooterLogo->delete();
        return view('contents.footer.manageFooter', ['id' => $id]);
    }
}
