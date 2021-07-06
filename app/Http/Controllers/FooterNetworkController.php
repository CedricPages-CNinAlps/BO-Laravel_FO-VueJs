<?php

namespace App\Http\Controllers;

use App\Models\FooterNetwork;
use Illuminate\Http\Request;

class FooterNetworkController extends Controller
{

    public function index()
    {
        $footerNetworksList = FooterNetwork::all();
        return response()->json($footerNetworksList);
    }

    // Méthode pour le back-office
    public function manageFooterNetworksList()
    {
        $footerNetworksList = FooterNetwork::all();
        return view('contents.footer.manageFooterNetworksList', ['footerNetworksList' => $footerNetworksList]);
    }

    // Méthode pour appeler la page d'ajout
    public function create()
    {
        return view('contents.footer.addFooterNetwork');
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newFooterNetwork = new FooterNetwork;
        $newFooterNetwork->name = $request->input('name');
        $newFooterNetwork->description = $request->input('description');
        $newFooterNetwork->save();
        return view('contents.footer.addedFooterNetwork', ['newFooterNetwork' => $newFooterNetwork]);
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editFooterNetwork = FooterNetwork::find($id);
        return view('contents.footer.editFooterNetwork', ['editFooterNetwork' => $editFooterNetwork]);
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateFooterNetwork = FooterNetwork::find($id);
        $updateFooterNetwork->name = $request->input('name');
        $updateFooterNetwork->description = $request->input('description');
        $updateFooterNetwork->save();
        return view('contents.footer.editedFooterNetwork', ['updateFooterNetwork' => $updateFooterNetwork]);
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteFooterNetwork = FooterNetwork::find($id);
        $deleteFooterNetwork->delete();
        return view('contents.footer.manageFooter', ['id' => $id]);
    }
}
