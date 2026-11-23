<?php

namespace App\Http\Controllers;

use App\Models\HeaderOnglet;

//use App\Models\Image;
use App\Models\Jumbotron;
use App\Models\Picture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JumbotronController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $images = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $onglets = HeaderOnglet::all();

        return view('contents.jumbotron.addJumbotron', compact('onglets', 'directories', 'images'));
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteJumbotron = Jumbotron::findOrFail($id);
        $deleteJumbotron->delete();

        return view('contents.jumbotron.jumbotronDelete', compact('id'));
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $images = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $editJumbotron = Jumbotron::findOrFail($id);
        $onglets = HeaderOnglet::all();

        return view('contents.jumbotron.editJumbotron', compact('editJumbotron', 'onglets', 'directories', 'images'));
    }

    public function view($id)
    {
        $showJumbotron = Jumbotron::findOrFail($id);

        return view('contents.jumbotron.showJumbotron', compact('showJumbotron'));
    }

    public function index()
    {
        $jumbotrons = Jumbotron::all();

        return response()->json($jumbotrons);
    }

    // Méthode pour le back-office
    public function manageJumbotrons(Request $request)
    {
        $query = $request->all();

        $onglets = HeaderOnglet::all();
//        $jumbotrons = Jumbotron::all();
        $jumbotrons = Jumbotron::orderBy('id', 'asc')
            ->when($request->queryPage, function ($query, $queryPage) {
                return $query->where('header_onglets_id', 'like', '%' . $queryPage . '%');
            })
            ->when($request->queryTitle, function ($query, $queryTitle) {
                return $query->where('title', 'like', '%' . $queryTitle . '%');
            })
            ->when($request->queryContent, function ($query, $queryContent) {
                return $query->where('content', 'like', '%' . $queryContent . '%');
            })
            ->paginate(6);

        $directoriesListPages = [1, 2, 3, 4, 5, 6];
        $directoriesPages = [];

        foreach ($directoriesListPages as $v) {
            $directoriesPages[$v] = $v;
            switch ($directoriesPages[$v]) {
                case 1:
                    $directoriesPages[$v] = 'Accueil';
                    break;
                case 2:
                    $directoriesPages[$v] = 'Groupe';
                    break;
                case 3:
                    $directoriesPages[$v] = 'Catalogue';
                    break;
                case 4:
                    $directoriesPages[$v] = 'Actualité';
                    break;
                case 5:
                    $directoriesPages[$v] = 'Agences';
                    break;
                case 6:
                    $directoriesPages[$v] = 'Prenons un café';
                    break;
            }
        }

        $countJumbotrons = Jumbotron::count();

        return view('contents.jumbotron.manageJumbotrons', compact('jumbotrons', 'onglets', 'directoriesPages', 'query', 'countJumbotrons'))
            ->with('i', (request()->input('page', 1) - 1) * 6);
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $request->validate([
            'header_onglets_id' => 'required|integer|exists:header_onglets,id',
            'title'             => 'required|string',
            'content'           => 'nullable|string',
            'img'               => 'required|string|max:255',
            'alt'               => 'required|string|max:255',
        ]);

        $newJumbotron = new Jumbotron();
        $newJumbotron->header_onglets_id = $request->input('header_onglets_id');
        $newJumbotron->title = $request->input('title');
//        $newJumbotron->content = $request->input('content');
        $newJumbotron->img = $request->input('img');
        $newJumbotron->alt = $request->input('alt');
        $newJumbotron->save();

        return view('contents.jumbotron.addedJumbotron', compact('newJumbotron'));
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $request->validate([
            'header_onglets_id' => 'required|integer|exists:header_onglets,id',
            'title'             => 'required|string',
            'content'           => 'nullable|string',
            'img'               => 'required|string|max:255',
            'alt'               => 'required|string|max:255',
        ]);

        $updateJumbotron = Jumbotron::findOrFail($id);
        $updateJumbotron->header_onglets_id = $request->input('header_onglets_id');
        $updateJumbotron->title = $request->input('title');
//        $updateJumbotron->content = $request->input('content');
        $updateJumbotron->img = $request->input('img');
        $updateJumbotron->alt = $request->input('alt');
        $updateJumbotron->save();

        return view('contents.jumbotron.editedJumbotron', compact('updateJumbotron'));
    }
}
