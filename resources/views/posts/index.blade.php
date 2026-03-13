<!DOCTYPE html>
<html>
<head>
    <title>Posts</title>
</head>
<body>

<h2>All Posts</h2>

{{-- Form ajouter post --}}
<form method="POST" action="/posts">
    @csrf
    <textarea name="content" placeholder="Write something..."></textarea>
    <br><br>
    <button type="submit">Post</button>
</form>

<hr>

{{-- Affichage posts --}}
@foreach($posts as $post)
    <p>{{ $post->content }}</p>

    {{-- Delete فقط لمالك post --}}
    @if($post->user_id == session('user_id'))
        <form method="POST" action="/posts/{{ $post->id }}">
            @csrf
            @method('DELETE')
            <button>Delete</button>
        </form>
    @endif
<form method="POST" action="/posts/{{ $post->id }}/like">
    @csrf
    <button type="submit">
        @if($post->isLiked())
            ❤️ Liked
        @else
            🤍 Like
        @endif
    </button>
</form>
    <a href="/posts/{{ $post->id }}/edit">
    <button>Update</button>
</a>
<hr>
@endforeach

<a href="/logout">Logout</a>

</body>
</html>