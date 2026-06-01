<?php

header("Content-Type: application/json");

require_once "utils/helpers.php";
require_once "utils/validator.php";

$file = "data/movies.json";
$method = $_SERVER['REQUEST_METHOD'];

$data = readData($file);

// GET
if ($method === 'GET') {
    $id = getId();

    if ($id) {
        foreach ($data as $movie) {
            if ($movie['id'] === $id) {
                response($movie);
            }
        }
        response(["error" => "Película no encontrada"], 404);
    }

    response($data);
}

// POST
if ($method === 'POST') {

    $input = json_decode(file_get_contents("php://input"), true);

    validateJSON($input);
    validateRequired($input);
    validateTypes($input);
    validateRanges($input);
    validateGenre($input);
    validatePoster($input);
    validateDuplicate($data, $input);

    $input['id'] = uniqid();

    $data[] = $input;

    saveData($file, $data);

    response($input, 201);
}

// PUT
if ($method === 'PUT') {

    $id = getId();
    validateId($id);

    $input = json_decode(file_get_contents("php://input"), true);

    validateJSON($input);

    foreach ($data as $index => $movie) {
        if ($movie['id'] === $id) {

            $updated = array_merge($movie, $input);

            validateTypes($updated);
            validateRanges($updated);
            validateGenre($updated);
            validatePoster($updated);

            $data[$index] = $updated;

            saveData($file, $data);

            response($updated);
        }
    }

    response(["error" => "Película no encontrada"], 404);
}

// DELETE
if ($method === 'DELETE') {

    $id = getId();
    validateId($id);

    foreach ($data as $index => $movie) {
        if ($movie['id'] === $id) {

            array_splice($data, $index, 1);

            saveData($file, $data);

            response(["message" => "Película eliminada"]);
        }
    }

    response(["error" => "Película no encontrada"], 404);
}

// Método no permitido
response(["error" => "Método no permitido"], 405);