<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Post {{ $post['id'] }}</title>
</head>
<body>
    <h1>Post {{ $post['id'] }} (GET per ID)</h1>
    <p><strong>Títol:</strong> {{ $post['title'] }}</p>
    <p><strong>Cos:</strong> {{ $post['body'] }}</p>
    <p><strong>userId:</strong> {{ $post['userId'] }}</p>
    <hr>
    <a href="{{ route('posts.index') }}">Tornar</a>
</body>
</html>