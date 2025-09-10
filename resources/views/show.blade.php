<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">{{ $post->title }}</h4>
            </div>
            <div class="card-body">
                <p class="card-text">{{ $post->body }}</p>
                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-outline-primary">Edit this post</a>
            </div>
        </div>
    </div>

</body>
</html>
