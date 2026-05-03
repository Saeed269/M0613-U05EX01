<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Posts</title>
</head>
<body>
    <h1>Llista de Posts (GET)</h1>
    <ul>
        @foreach ($posts as $post)
            <li>
                <strong>{{ $post['id'] }}. {{ $post['title'] }}</strong>
                <a href="{{ route('posts.show', $post['id']) }}">[Veure]</a>
            </li>
        @endforeach
    </ul>
    <hr>
    <a href="{{ route('posts.store') }}">Crear Post (POST)</a> |
    <a href="{{ route('posts.update', 1) }}">Actualitzar Post 1 (PUT)</a> |
    <a href="{{ route('posts.destroy', 1) }}">Eliminar Post 1 (DELETE)</a>
</body>
</html>