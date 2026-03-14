<!DOCTYPE html>
<html>
<head>
    <title>Posts</title>
</head>
<body>

<h2>All Posts</h2>

<form method="POST" action="/posts">
    @csrf
    <textarea name="content" placeholder="Write something..."></textarea>
    <br><br>
    <button type="submit">Post</button>
</form>

<hr>

@foreach($posts as $post)
    <p>{{ $post->content }}</p>

    @if($post->user_id == session('user_id'))

        <form method="POST" action="/posts/{{ $post->id }}">
            @csrf
            @method('DELETE')
            <button>Delete</button>
        </form>

        <a href="/posts/{{ $post->id }}/edit">
            <button>Update</button>
        </a>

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

    <hr>
@endforeach

<a href="/logout">Logout</a>

</body>
</html>