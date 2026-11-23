<?php

namespace App\Http\Controllers;

use App\Models\HeaderOnglet;
use Illuminate\Http\Request;

class HeaderOngletController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        return view('contents.header.addTab');
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteTab = HeaderOnglet::findOrFail($id);
        $deleteTab->delete();

        return view('contents.header.tabDelete', ['id' => $id]);
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editTab = HeaderOnglet::findOrFail($id);

        return view('contents.header.editTab', ['editTab' => $editTab]);
    }

    // Méthode pour le front-office
    public function index()
    {
        $onglets = HeaderOnglet::where('visibility', 'on')->get(); // C7 : seuls les éléments en ligne sont publics

        return response()->json($onglets);
    }

    // Méthode pour le back-office
    public function manageTabs()
    {
        $tabs = HeaderOnglet::all();

        return view('contents.header.manageHeader', ['tabs' => $tabs]);
    }

    // Méthode montrant l'ajout
    public function store(Request $request)
    {
        $request->validate([
            'onglet' => 'required|string|max:191',
            'route'  => 'required|string|max:191',
            'icon'   => 'required|string|max:191',
        ]);

        $newTab         = new HeaderOnglet();
        $newTab->visibility = null;
        $newTab->onglet = $request->input('onglet');
        $newTab->route  = $request->input('route');
        $newTab->icon  = $request->input('icon');
        $newTab->save();

        return view('contents.header.addedTab', ['newTab' => $newTab]);
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $request->validate([
            'onglet' => 'required|string|max:191',
            'route'  => 'required|string|max:191',
            'icon'   => 'required|string|max:191',
        ]);

        $updateTab         = HeaderOnglet::findOrFail($id);
        $updateTab->visibility = $updateTab->visibility;
        $updateTab->onglet = $request->input('onglet');
        $updateTab->route  = $request->input('route');
        $updateTab->icon  = $request->input('icon');
        $updateTab->save();

        return view('contents.header.editedTab', ['updateTab' => $updateTab]);
    }

    public function manageUpdate(Request $request, $id)
    {
        $request->validate([
            'visibility' => 'required|in:on,null',
        ]);

        $updateTab = HeaderOnglet::findOrFail($id);
        $updateTab->visibility = $request->input('visibility');
        $updateTab->save();

        return redirect()->route('header-manage');
    }
}
