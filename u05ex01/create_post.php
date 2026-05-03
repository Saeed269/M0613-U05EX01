<?php
require_once 'config.php';

function createPost(array $data) {
    $json = json_encode($data);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, API_BASE_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $httpCode !== 201) {
        return ['error' => 'Error en la petición POST', 'code' => $httpCode];
    }

    return json_decode($response, true);
}

$newPost = [
    'title'  => 'Post de prueba',
    'body'   => 'Contenido del post de prueba',
    'userId' => 1,
];

header('Content-Type: application/json');
echo json_encode(createPost($newPost), JSON_PRETTY_PRINT);