<?php
require_once 'config.php';

function getPosts() {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, API_BASE_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    $curlErrno = curl_errno($ch);
    curl_close($ch);

    if ($response === false || $httpCode !== 200) {
    return ['error' => 'Error en la petición GET', 'code' => $httpCode, 'curl_error' => $curlError, 'curl_errno' => $curlErrno];
    }

    $posts = json_decode($response, true);
    return array_slice($posts, 0, 5);
}

header('Content-Type: application/json');
echo json_encode(getPosts(), JSON_PRETTY_PRINT);