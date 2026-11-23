<?php

namespace App\Http\Controllers;

use App\Models\DeletedUrl;
use App\Models\Limit;
use App\Models\Picture;
use App\Models\Post;
use App\Support\Slug;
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
        $request->validate([
            'name'     => 'required|string|max:191',
            'abstract' => 'required|string',
            'content'  => 'nullable|string',
            'img'      => 'required|string|max:191',
            'alt'      => 'required|string|max:191',
        ]);

        $newPost = new Post();
        $newPost->visibility = 'null';
        $newPost->name = $request->input('name');

        $newPost->urlSEO = Slug::unique(Slug::make($newPost->name), Post::class, 'urlSEO');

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
        $request->validate([
            'abstract'    => 'required|string',
            'content'     => 'nullable|string',
            'img'         => 'required|string|max:191',
            'alt'         => 'required|string|max:191',
            'columncount' => 'nullable|integer|min:0',
            'columngap'   => 'nullable|integer|min:0',
        ]);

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
        $request->validate([
            'visibility' => 'required|in:on,null',
        ]);

        $updatePost = Post::findOrFail($id);
        $updatePost->visibility = $request->input('visibility');
        $updatePost->save();

        return redirect()->route('posts-manage');
    }

}
