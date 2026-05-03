<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Els meus Favorits</title>
</head>
<body>
    <h1>Els meus Favorits</h1>
    <a href="{{ route('favorites.index') }}">Tornar als posts</a>
    <hr>
    @if ($favorites->isEmpty())
        <p>No tens cap favorit encara.</p>
    @else
        <ul>
            @foreach ($favorites as $favorite)
                <li>
                    <strong>{{ $favorite->post_id }}. {{ $favorite->title }}</strong>
                    <a href="{{ route('favorites.destroy', $favorite->post_id) }}">🗑 Eliminar</a>
                </li>
            @endforeach
        </ul>
    @endif
</body>
</html>