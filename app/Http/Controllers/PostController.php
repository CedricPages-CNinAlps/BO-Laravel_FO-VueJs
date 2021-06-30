<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{

    public function create() {
        $post = Post::draft();
        return $this->edit($post);
    }

    public function index () {
        return Post::notDraft()->get();
    }

    public function edit(Post $post) {
        return view('posts.edit', ['post' => $post, 'editor' => 'alloy']);
    }

    public function update(Request $request, Post $post) {
        $post->update($request->all());
        return redirect()->route('posts.edit', ['id' => $post->id])->with('success', 'Article modifié');
    }

}
