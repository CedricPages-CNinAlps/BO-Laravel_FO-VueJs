<?php

namespace App\Http\Controllers;

use App\Models\DeletedUrl;
use App\Models\Limit;
use App\Models\Picture;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use function PHPUnit\Framework\isEmpty;

class PostController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $images = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $postAdd = Post::draft();

        return view('contents.posts.addPost', compact('postAdd', 'directories', 'images'));
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deletePost = Post::findOrFail($id);

        $newDeletedURL = new DeletedUrl();
        $newDeletedURL->pageOrigine = 'Actualités';
        $newDeletedURL->urlDeleted = '/actualites/' . $deletePost['urlSEO'];
        $newDeletedURL->urlRedirect = '/actualites';
        $newDeletedURL->save();

        $deletePost->delete();

        return view('contents.posts.postDelete', compact('id'));
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $images = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $editPost = Post::findOrFail($id);

        return view('contents.posts.editPost', compact('editPost', 'directories', 'images'));
    }

    public function view($id)
    {
        $showPost = Post::findOrFail($id);

        return view('contents.posts.showPost', compact('showPost'));
    }

    public function indexPost()
    {
        $posts = Post::where('visibility', 'on')->get(); // C7 : seuls les éléments en ligne sont publics

        return response()->json($posts);
    }

    // Méthode pour le back-office
    public function managePosts(Request $request)
    {
        $query = $request->all();

        $posts = Post::orderBy('id', 'asc')
            ->when($request->queryName, function ($query, $queryName) {
                return $query->where('name', 'like', '%' . $queryName . '%');
            })
            ->when($request->queryAbstract, function ($query, $queryAbstract) {
                return $query->where('abstract', 'like', '%' . $queryAbstract . '%');
            })
            ->when($request->queryContent, function ($query, $queryContent) {
                return $query->where('content', 'like', '%' . $queryContent . '%');
            })
            ->when($request->queryVisibility, function ($query, $queryVisibility) {
                return $query->where('visibility', 'like', '%' . $queryVisibility . '%');
            })
            ->paginate(10);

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

        $countPosts = Post::count();
        $limitPosts = Limit::all();

        return view('contents.posts.managePosts', compact('posts', 'query', 'optionVisibility', 'countPosts', 'limitPosts'))
            ->with('i', (request()->input('page', 1) - 1) * 10);
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newPost = new Post();
        $newPost->visibility = 'null';
        $newPost->name = $request->input('name');

        $urlPostGenerate = $this->Url_Rewriting($newPost->name);

        $url = Post::select('urlSEO')->where('urlSEO', '=', $urlPostGenerate)->value('urlSEO');
        $urlCount = Post::select('urlSEO')->where('urlSEO', '=', $urlPostGenerate)->count();
        if ($url !== null && $urlCount === 1) {
            for ($i = 1; $i <= 25; $i++) {
                $j = 25 - ($i - 1);
                $urlIncrement = Post::select('urlSEO')->where('urlSEO', '=', $urlPostGenerate . '-' . $j)->value('urlSEO');
                $urlCountIncrement = Post::select('urlSEO')->where('urlSEO', '=', $urlPostGenerate . '-' . $j)->count();
                if ($urlIncrement === null && $urlCountIncrement !== $i) {
                    $newPost->urlSEO = $urlPostGenerate . '-' . $j;
                }
            }
        } else {
            $newPost->urlSEO = $urlPostGenerate;
        }

        $newPost->abstract = $request->input('abstract');
        $newPost->content = $request->input('content');
        $newPost->img = $request->input('img');
        $newPost->alt = $request->input('alt');
        $newPost->save();

        return view('contents.posts.addedPost', compact('newPost'));
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updatePost = Post::findOrFail($id);
        $updatePost->visibility = $updatePost->visibility;
        $updatePost->abstract = $request->input('abstract');
        $updatePost->content = $request->input('content');
        $updatePost->img = $request->input('img');
        $updatePost->alt = $request->input('alt');
        $request->input('columncount') === null ? $updatePost->columncount = 2 : $updatePost->columncount = $request->input('columncount');
        $request->input('columngap')=== null ? $updatePost->columngap = 40 : $updatePost->columngap = $request->input('columngap');
        $updatePost->save();

        return view('contents.posts.editedPost', ['updatePost' => $updatePost, 'editor' => 'tinymce']);
    }

    public function manageUpdate(Request $request, $id)
    {
        $updatePost = Post::findOrFail($id);
        $updatePost->visibility = $request->input('visibility');
        $updatePost->save();

        return redirect()->route('posts-manage');
    }

    public function Url_Rewriting($name)
    {
        // On remplace les accents par des lettres sans
        $deletAccents = str_replace(
            array('Æ', 'æ', 'Œ', 'œ', 'À', 'Á', 'Â', 'Ä', 'Å', 'à', 'á', 'â', 'à', 'ä', 'å', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ø', 'ò', 'ó', 'ô', 'õ', 'ö', 'ø', 'È', 'É', 'Ê', 'Ë', 'è', 'é', 'ê', 'ë', 'Ç', 'ç', 'Ì', 'Í', 'Î', 'Ï', 'ì', 'í', 'î', 'ï', 'Ù', 'Ú', 'Û', 'Ü', 'ù', 'ú', 'û', 'ü', 'ÿ', 'Ñ', 'ñ', '+'),
            array('ae', 'ae', 'oe', 'oe', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'c', 'c', 'i', 'i', 'i', 'i', 'i', 'i', 'i', 'i', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'y', 'n', 'n', 'plus'),
            trim($name)
        );

        $name = preg_replace('#[^0-9a-z]+#i', '-', trim($deletAccents));

        // On remplace les tirets multiples qui se suivent par un seul tiret
        $name = preg_replace('#-{2,3}#', '-', trim($name));

        // On remplace les espaces et les apostrophes par des tirets et on met tout en minuscule
        $name = strtolower(preg_replace('#[[:space:]]+#', '-', trim($name)));

        return $name;
    }
}
