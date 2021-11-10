<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\HeaderOnglet;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $onglets = HeaderOnglet::all();

        return view('contents.content.addContent', ['onglets' => $onglets]);
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteContent = Content::find($id);
        $deleteContent->delete();

        return view('contents.content.ContentDelete', ['id' => $id]);
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editContent = Content::find($id);
        $onglets     = HeaderOnglet::all();

        return view('contents.content.editContent', ['editContent' => $editContent, 'onglets' => $onglets]);
    }

    public function index()
    {
        $contents = Content::all();

        return response()->json($contents);
    }

    // Méthode pour le back-office
    public function manageContents()
    {
        $contents = Content::all();
        $onglets  = HeaderOnglet::all();

        return view('contents.content.manageContents', ['contents' => $contents, 'onglets' => $onglets]);
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newContent                    = new Content();
        $newContent->header_onglets_id = $request->input('header_onglets_id');
        $newContent->titre_h2          = $request->input('titre_h2');
        $newContent->content           = $request->input('content');
        $newContent->position          = $request->input('position');
        $newContent->save();

        $onglets = HeaderOnglet::all();

        return view('contents.content.addedContent', ['newContent' => $newContent, 'onglets' => $onglets]);
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateContent                    = Content::find($id);
        $updateContent->header_onglets_id = $request->input('header_onglets_id');
        $updateContent->titre_h2          = $request->input('titre_h2');
        $updateContent->content           = $request->input('content');
        $updateContent->position          = $request->input('position');
        $updateContent->save();

        $onglets = HeaderOnglet::all();

        return view('contents.content.editedContent', ['updateContent' => $updateContent, 'onglets' => $onglets]);
    }
}
