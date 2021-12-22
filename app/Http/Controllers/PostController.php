<?php

namespace App\Http\Controllers;

//use App\Models\Image;
use App\Models\Picture;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function createPost()
    {
        $images      = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $postAdd     = Post::draft();

        return view('contents.posts.addPost', ['postAdd' => $postAdd, 'directories' => $directories, 'images' => $images]);
    }

    //----------------------------------------------------------------------------------------------------//

    public function createTest()
    {
        $post = Post::draft();

        return $this->edit($post);
    }

    // Méthode de confirmation de suppression
    public function destroyPost($id)
    {
        $deletePost = Post::find($id);
        $deletePost->delete();

        return view('contents.posts.postDelete', ['id' => $id]);
    }

    // Méthode pour appeler la page d'édition
    public function editPost($id)
    {
        $images      = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $editPost    = Post::find($id);

        return view('contents.posts.editPost', ['editPost' => $editPost, 'directories' => $directories, 'images' => $images]);
    }

    public function editTest(Post $post)
    {
        return view('contents.posts.edit', ['postEdit' => $post, 'editor' => 'tinymce']);
    }

    public function indexPost()
    {
        $posts = Post::all();

        return response()->json($posts);
    }

    public function indexTest()
    {
        return Post::notDraft()->get();
    }

    // Méthode pour le back-office
    public function managePosts(Request $request)
    {
        $query = $request->all();

        $posts = Post::orderBy('id','asc')
            ->when($request->queryName, function ($query, $queryName) {
                return $query->where('name', 'like', '%'.$queryName.'%');
            })
            ->when($request->queryAbstract, function ($query, $queryAbstract) {
                return $query->where('abstract', 'like', '%'.$queryAbstract.'%');
            })
            ->when($request->queryContent, function ($query, $queryContent) {
                return $query->where('content', 'like', '%'.$queryContent.'%');
            })
            ->paginate(5);

        $countPosts = Post::count();

        return view('contents.posts.managePosts', compact('posts', 'query', 'countPosts'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    // Méthode montrant l'ajout
    public function showPost(Request $request)
    {
        $newPost           = new Post();
        $newPost->name     = $request->input('name');
        $newPost->urlSEO   = $this->Url_Rewriting($newPost->name);
        $newPost->abstract = $request->input('abstract');
        $newPost->content  = $request->input('content');
        $newPost->img      = $request->input('img');
        $newPost->alt      = $request->input('alt');
        $newPost->save();

        return view('contents.posts.addedPost', ['newPost' => $newPost]);
    }

    // Méthode montrant la mise à jour
    public function updatePost(Request $request, $id)
    {
        $updatePost       = Post::find($id);
        $updatePost->name = $request->input('name');
//        $updatePost->urlSEO = $this->Url_Rewriting($updatePost->name);
        $updatePost->abstract = $request->input('abstract');
        $updatePost->content  = $request->input('content');
        $updatePost->img      = $request->input('img');
        $updatePost->alt      = $request->input('alt');
        $updatePost->save();

        return view('contents.posts.editedPost', ['updatePost' => $updatePost, 'editor' => 'tinymce']);
    }

    public function updateTest(Request $request, Post $post)
    {
        $post->update($request->all());

        return redirect()->route('posts.edit', ['id' => $post->id])->with('success', 'Article modifié');
    }

    public function Url_Rewriting($name)
    {
        // On supprime tous les caractères spéciaux en ne gardant que les alphanumériques :
        $name = preg_replace('#[^0-9a-z]+#i', '-', $name);

        // On supprime les accents
        str_replace(
            'ÀÁÂàÄÅàáâàäåÒÓÔÕÖØòóôõöøÈÉÊËèéêëÇçÌÍÎÏ'.'ìíîïÙÚÛÜùúûüÿÑñ',
            'AAAAAAaaaaaaOOOOOOooooooEEEEeeeeCcIIIIiiiiUUUUuuuuyNn',
            $name
        );

        // On remplace les espaces et les apostrophes par des tirets et on met tout en minuscule
        $name = strtolower(preg_replace('#[[:space:]]+#', '-', $name));

        // On remplace les tirets multiples qui se suivent par un seul tiret
        $name = preg_replace('#-{2,3}#', '-', $name);

        return $name;
    }
}
