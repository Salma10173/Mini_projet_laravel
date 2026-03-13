<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Like;
use App\Models\Post;

class LikeController extends Controller
{
    public function toggle(Post $post){
        $user_id = session('user_id');

        // Check if user already liked
        $like = Like::where('post_id', $post->id)
                    ->where('user_id', $user_id)
                    ->first();

        if($like){
            // Unlike
            $like->delete();
        } else {
            // Like
            Like::create([
                'post_id' => $post->id,
                'user_id' => $user_id
            ]);
        }

        return back();
    }
}