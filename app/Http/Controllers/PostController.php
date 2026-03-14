<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PostController extends Controller
{
    use AuthorizesRequests;

    public function index(){
        $posts = Post::latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function store(Request $r){
        $r->validate([
            'content' => 'required|string'
        ]);

        Post::create([
            'content' => $r->content,
            'user_id' => session('user_id')
        ]);
        return back();
    }

    public function edit(Post $post){
        return view('posts.edit', compact('post'));
    }

    public function update(Request $r, Post $post)
    {
        if(session('user_id') !== $post->user_id){
            abort(403);
        }

        $r->validate([
            'content' => 'required|string'
        ]);

        $post->update([
            'content'=>$r->content
        ]);

        return redirect('/posts');
    }

    public function destroy(Post $post)
    {
        if(session('user_id') !== $post->user_id){
            abort(403);
        }

        $post->delete();

        return redirect('/posts')->with('success', 'Post deleted successfully.');
    }
}