<?php
require_once 'config.php';

function updatePost(int $id, array $data) {
    $json = json_encode($data);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, API_BASE_URL . '/' . $id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $httpCode !== 200) {
        return ['error' => 'Error en la petición PUT', 'code' => $httpCode];
    }

    return json_decode($response, true);
}

$updatedData = [
    'id'     => 1,
    'title'  => 'Título actualizado',
    'body'   => 'Cuerpo actualizado',
    'userId' => 1,
];

header('Content-Type: application/json');
echo json_encode(updatePost(1, $updatedData), JSON_PRETTY_PRINT);