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
//        dd($contentAdd);

//        return view('contents.content.addContent', compact('onglets'));
        return view('contents.content.addContent', compact('onglets', 'contentAdd'));
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteContent = Content::find($id);
        $deleteContent->delete();

        return view('contents.content.contentDelete', ['id' => $id]);
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editContent = Content::find($id);
        $onglets     = HeaderOnglet::all();

        return view('contents.content.editContent', compact('editContent', 'onglets'));
    }

    public function index()
    {
        $contents = Content::all();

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
            ->paginate(5);

        $directoriesListPages = [1,2,3,4,5,6];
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

        foreach ($directoriesListPosition as $v){
            $directoriesPosition[$v] = ucfirst($v);
        }

        $countContents = Content::count();

        return view('contents.content.manageContents', compact('contents', 'onglets', 'directoriesPages', 'directoriesPosition', 'query', 'countContents'))
            ->with('i', (request()->input('page', 1) - 1) * 5);

    }

    // Méthode montrant l'ajout
    public function show(Request $request, Content $content)
    {
//        $newContent                    = new Content();
//        $newContent->header_onglets_id = $request->input('header_onglets_id');
//        $newContent->titre_h2          = $request->input('titre_h2');
//        $newContent->content           = $request->input('content');
//        $newContent->position          = $request->input('position');
//        $newContent->save();

        $content->update($request->except(['_token']));
//        $onglets = HeaderOnglet::all();

//        return view('contents.content.addedContent', compact('newContent', 'onglets'));
        return redirect()->route('contents-manage');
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

        return view('contents.content.editedContent', compact('updateContent', 'onglets'));
    }
}
