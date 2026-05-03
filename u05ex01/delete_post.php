<?php
require_once 'config.php';

function deletePost(int $id) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, API_BASE_URL . '/' . $id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) {
        return ['error' => 'Error en la petición DELETE', 'code' => $httpCode];
    }

    return ['message' => 'Post ' . $id . ' eliminado correctamente', 'code' => $httpCode];
}

header('Content-Type: application/json');
echo json_encode(deletePost(1), JSON_PRETTY_PRINT);