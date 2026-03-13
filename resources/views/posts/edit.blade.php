<h2>Edit Post</h2>

<form method="POST" action="/posts/{{ $post->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="content" value="{{ $post->content }}">

    <button>Update</button>

</form>

<a href="/posts">Back</a>