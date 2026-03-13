<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['content','user_id'];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function likes(){
        return $this->hasMany(Like::class);
    }

    // Check if current user liked the post
    public function isLiked(){
        return $this->likes()->where('user_id', session('user_id'))->exists();
    }

    // Count likes
    public function likeCount(){
        return $this->likes()->count();
    }
}