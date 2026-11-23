<?php

namespace App\Http\Controllers;

use App\Models\Footer;
use App\Models\FooterNetwork;
//use App\Models\Image;
use App\Models\Picture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FooterNetworkController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $images      = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $footers     = Footer::all();

        return view('contents.footer.addFooterNetwork', ['footers' => $footers, 'directories' => $directories, 'images' => $images]);
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteFooterNetwork = FooterNetwork::findOrFail($id);
        $deleteFooterNetwork->delete();

        return view('contents.footer.manageFooter', ['id' => $id]);
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $images            = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $editFooterNetwork = FooterNetwork::findOrFail($id);
        $footers           = Footer::all();

        return view('contents.footer.editFooterNetwork', ['editFooterNetwork' => $editFooterNetwork, 'footers' => $footers, 'directories' => $directories, 'images' => $images]);
    }

    public function index()
    {
        $footerNetworksList = FooterNetwork::all();

        return response()->json($footerNetworksList);
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $request->validate([
            'footers_id'  => 'required|integer|exists:footers,id',
            'nameNetwork' => 'nullable|string|max:255',
            'altNetwork'  => 'nullable|string|max:255',
            'srcNetwork'  => 'nullable|string|max:255',
            'urlNetwork'  => 'nullable|string|max:255',
        ]);

        $newFooterNetwork              = new FooterNetwork();
        $newFooterNetwork->footers_id  = $request->input('footers_id');
        $newFooterNetwork->nameNetwork = $request->input('nameNetwork');
        $newFooterNetwork->altNetwork  = $request->input('altNetwork');
        $newFooterNetwork->srcNetwork  = $request->input('srcNetwork');
        $newFooterNetwork->urlNetwork  = $request->input('urlNetwork');
        $newFooterNetwork->save();

        return redirect()->route('footer-manage');
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $request->validate([
            'footers_id'  => 'required|integer|exists:footers,id',
            'nameNetwork' => 'nullable|string|max:255',
            'altNetwork'  => 'nullable|string|max:255',
            'srcNetwork'  => 'nullable|string|max:255',
            'urlNetwork'  => 'nullable|string|max:255',
        ]);

        $updateFooterNetwork              = FooterNetwork::findOrFail($id);
        $updateFooterNetwork->footers_id  = $request->input('footers_id');
        $updateFooterNetwork->nameNetwork = $request->input('nameNetwork');
        $updateFooterNetwork->altNetwork  = $request->input('altNetwork');
        $updateFooterNetwork->srcNetwork  = $request->input('srcNetwork');
        $updateFooterNetwork->urlNetwork  = $request->input('urlNetwork');
        $updateFooterNetwork->save();

        return redirect()->route('footer-manage');
    }
}
