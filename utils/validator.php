<?php

// Valida que el JSON sea correcto
function validateJSON($input) {
    if (json_last_error() !== JSON_ERROR_NONE) {
        response(["error" => "JSON inválido"], 400);
    }
}

// Valida campos obligatorios
function validateRequired($input) {
    $required = ['title','year','director','duration','genre','rate'];

    foreach ($required as $field) {
        if (!isset($input[$field])) {
            response(["error" => "Falta el campo: $field"], 400);
        }
    }
}

// Valida tipos de datos
function validateTypes($input) {

    if (!is_string($input['title'])) {
        response(["error" => "title debe ser texto"], 400);
    }

    if (!is_int($input['year'])) {
        response(["error" => "year debe ser entero"], 400);
    }

    if (!is_string($input['director'])) {
        response(["error" => "director debe ser texto"], 400);
    }

    if (!is_int($input['duration'])) {
        response(["error" => "duration debe ser entero"], 400);
    }

    if (!is_array($input['genre'])) {
        response(["error" => "genre debe ser un array"], 400);
    }

    if (!is_float($input['rate']) && !is_int($input['rate'])) {
        response(["error" => "rate debe ser numérico"], 400);
    }
}

// Valida rangos
function validateRanges($input) {

    $year = $input['year'];
    $currentYear = (int)date("Y");

    if ($year < 1888 || $year > $currentYear) {
        response(["error" => "year fuera de rango"], 400);
    }

    if ($input['duration'] <= 0) {
        response(["error" => "duration debe ser mayor a 0"], 400);
    }

    if ($input['rate'] < 0 || $input['rate'] > 10) {
        response(["error" => "rate debe estar entre 0 y 10"], 400);
    }
}

// Valida estructura de genre
function validateGenre($input) {
    foreach ($input['genre'] as $g) {
        if (!is_string($g)) {
            response(["error" => "cada género debe ser texto"], 400);
        }
    }
}

// Valida URL de poster
function validatePoster($input) {
    if (isset($input['poster']) && !filter_var($input['poster'], FILTER_VALIDATE_URL)) {
        response(["error" => "poster debe ser una URL válida"], 400);
    }
}

// Valida que exista el ID
function validateId($id) {
    if (!$id) {
        response(["error" => "ID requerido"], 400);
    }
}

// Evita duplicados (title + year)
function validateDuplicate($data, $input) {
    foreach ($data as $movie) {
        if ($movie['title'] === $input['title'] && $movie['year'] === $input['year']) {
            response(["error" => "película duplicada"], 400);
        }
    }
}