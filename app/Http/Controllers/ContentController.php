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
        $contentAdd = Content::draft();

        return view('contents.content.addContent', compact('onglets', 'contentAdd'));
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteContent = Content::findOrFail($id);
        $deleteContent->delete();

        return view('contents.content.contentDelete', compact('id'));
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editContent = Content::findOrFail($id);
        $onglets     = HeaderOnglet::all();

        return view('contents.content.editContent', compact('editContent', 'onglets'));
    }

    public function show($id)
    {
        $showContent = Content::findOrFail($id);
        $onglets     = HeaderOnglet::all();

        return view('contents.content.showContent', compact('showContent', 'onglets'));
    }

    public function index()
    {
        $contents = Content::where('visibility', 'on')->get(); // C7 : seuls les éléments en ligne sont publics

        return response()->json($contents);
    }

    // Méthode pour le back-office
    public function manageContents(Request $request)
    {
        $query = $request->all();
        $onglets  = HeaderOnglet::all();

        $contents = Content::orderBy('id','asc')
            ->when($request->queryPage, function ($query, $queryPage) {
                return $query->where('header_onglets_id', 'like', '%'.$queryPage.'%');
            })
            ->when($request->queryPosition, function ($query, $queryPosition) {
                return $query->where('position', 'like', '%'.$queryPosition.'%');
            })
            ->when($request->queryTitle, function ($query, $queryTitle) {
                return $query->where('titre_h2', 'like', '%'.$queryTitle.'%');
            })
            ->when($request->queryContent, function ($query, $queryContent) {
                return $query->where('content', 'like', '%'.$queryContent.'%');
            })
            ->when($request->queryVisibility, function ($query, $queryVisibility) {
                return $query->where('visibility', 'like', '%' . $queryVisibility . '%');
            })
            ->paginate(5);

//        $directoriesListID = HeaderOnglet::select('id')->get();
//        $directoriesID = [];
//        for ($i = 0; $i < count($directoriesListID); $i++){
//            if (!empty($directoriesListID[$i])) {
//                $intermed = $directoriesID;
//                $val = explode(',', $directoriesListID[$i]);
//                $cat = array_merge($intermed, $val);
//                $directoriesID = $cat;
//            }
//        }
//        $directoriesID = array_unique($directoriesID);
//        $directoriesListName = [];
//        for ($i = 0; $i < count($onglets); $i++){
//            if (!empty($onglets[$i]['onglet'])) {
//                $intermed = $directoriesListName;
//                $val = explode(',', $onglets[$i]['onglet']);
//                $cat = array_merge($intermed, $val);
//                $directoriesListName = $cat;
//            }
//        }
//        $directoriesListName = array_unique($directoriesListName);
        $directoriesListPages = [1,2,3,4,5,6,7];
        $directoriesListPosition = ['top','center','bottom'];
        $directoriesPages = [];
        $directoriesPosition = [];

        foreach ($directoriesListPages as $v){
            $directoriesPages[$v] = $v;
            switch ($directoriesPages[$v]) {
                case 1:
                    $directoriesPages[$v] = 'Accueil';
                    break;
                case 2:
                    $directoriesPages[$v] = 'Groupe';
                    break;
                case 3:
                    $directoriesPages[$v] = 'Nos marques';
                    break;
                case 4:
                    $directoriesPages[$v] = 'Nos produits';
                    break;
                case 5:
                    $directoriesPages[$v] = 'Actualité';
                    break;
                case 6:
                    $directoriesPages[$v] = 'Agences';
                    break;
                case 7:
                    $directoriesPages[$v] = 'Prenons un café';
                    break;
            }
        }

        foreach ($directoriesListPosition as $v){
            $directoriesPosition[$v] = ucfirst($v);
        }

        $optionVisibilityList = ['on','null'];
        $optionVisibility = [];

        foreach ($optionVisibilityList as $v) {
            switch ($v) {
                case 'on':
                    $optionVisibility[$v] = 'En ligne';
                    break;
                case 'null':
                    $optionVisibility[$v] = 'Hors ligne';
                    break;
            }
        }

        $countContents = Content::count();

        return view('contents.content.manageContents', compact('contents', 'onglets', 'optionVisibility', 'directoriesPages', 'directoriesPosition', 'query', 'countContents'))
            ->with('i', (request()->input('page', 1) - 1) * 5);

    }

    // Méthode montrant l'ajout
    public function store(Request $request, Content $content)
    {
        $request->validate([
            'header_onglets_id' => 'required|integer|exists:header_onglets,id',
            'titre_h2'          => 'nullable|string|max:255',
            'content'           => 'nullable|string',
            'position'          => 'required|string|max:255',
        ]);

        $content->update($request->except(['_token']));

        return redirect()->route('contents-manage');
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $request->validate([
            'header_onglets_id' => 'required|integer|exists:header_onglets,id',
            'titre_h2'          => 'nullable|string|max:255',
            'content'           => 'nullable|string',
            'position'          => 'required|string|max:255',
        ]);

        $updateContent                    = Content::findOrFail($id);
        $updateContent->header_onglets_id = $request->input('header_onglets_id');
        $updateContent->visibility = $updateContent->visibility;
        $updateContent->titre_h2          = $request->input('titre_h2');
        $updateContent->content           = $request->input('content');
        $updateContent->position          = $request->input('position');
        $updateContent->save();

        $onglets = HeaderOnglet::all();

        return view('contents.content.editedContent', compact('updateContent', 'onglets'));
    }

    public function manageUpdate(Request $request, $id)
    {
        $request->validate([
            'visibility' => 'required|in:on,null',
        ]);

        $updateContent = Content::findOrFail($id);
        $updateContent->visibility = $request->input('visibility');
        $updateContent->save();

        return redirect()->route('contents-manage');
    }
}
