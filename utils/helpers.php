<?php

// Lee el archivo JSON
function readData($file) {
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }

    $json = file_get_contents($file);
    return json_decode($json, true);
}

// Guarda el archivo JSON con bloqueo para evitar concurrencia
function saveData($file, $data) {
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);
}

// Obtiene el ID desde la URL
function getId() {
    return $_GET['id'] ?? null;
}

// Respuesta estándar en JSON
function response($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}