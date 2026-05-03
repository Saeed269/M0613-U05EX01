<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultat {{ $action }}</title>
</head>
<body>
    <h1>Resultat de la petició {{ $action }}</h1>
    <pre>{{ json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
    <hr>
    <a href="{{ route('posts.index') }}">Tornar</a>
</body>
</html>