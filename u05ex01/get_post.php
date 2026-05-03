<?php
require_once 'config.php';

function getPostById(int $id) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, API_BASE_URL . '/' . $id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $httpCode !== 200) {
        return ['error' => 'Post no encontrado', 'code' => $httpCode];
    }

    return json_decode($response, true);
}

header('Content-Type: application/json');
echo json_encode(getPostById(1), JSON_PRETTY_PRINT);