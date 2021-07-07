<?php

namespace App\Http\Controllers;

use App\Models\Footer;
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
        $footers = Footer::all();
        return view('contents.footer.addFooterNetwork', ['footers' => $footers]);
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newFooterNetwork = new FooterNetwork;
        $newFooterNetwork->footers_id = $request->input('footers_id');
        $newFooterNetwork->nameNetwork = $request->input('nameNetwork');
        $newFooterNetwork->altNetwork = $request->input('altNetwork');
        $newFooterNetwork->srcNetwork = $request->input('srcNetwork');
        $newFooterNetwork->save();
        return redirect()->route('footer-manage');
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editFooterNetwork = FooterNetwork::find($id);
        $footers = Footer::all();

        return view('contents.footer.editFooterNetwork', ['editFooterNetwork' => $editFooterNetwork, 'footers' => $footers]);
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateFooterNetwork = FooterNetwork::find($id);
        $updateFooterNetwork->footers_id = $request->input('footers_id');
        $updateFooterNetwork->nameNetwork = $request->input('nameNetwork');
        $updateFooterNetwork->altNetwork = $request->input('altNetwork');
        $updateFooterNetwork->srcNetwork = $request->input('srcNetwork');
        $updateFooterNetwork->save();

        return redirect()->route('footer-manage');
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteFooterNetwork = FooterNetwork::find($id);
        $deleteFooterNetwork->delete();
        return view('contents.footer.manageFooter', ['id' => $id]);
    }
}
