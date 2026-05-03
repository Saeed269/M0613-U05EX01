<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Afegir Favorits</title>
</head>
<body>
    <h1>Posts de l'API</h1>
    <a href="{{ route('favorites.list') }}">Veure els meus favorits</a>
    <hr>
    <ul>
        @foreach ($posts as $post)
            <li>
                <strong>{{ $post['id'] }}. {{ $post['title'] }}</strong>
                @if (in_array($post['id'], $favoriteIds))
                    <span>⭐ Ja és favorit</span>
                @else
                    <a href="{{ route('favorites.store', $post['id']) }}">+ Afegir a favorits</a>
                @endif
            </li>
        @endforeach
    </ul>
</body>
</html>