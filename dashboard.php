<?php

session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$movies = json_decode(
    file_get_contents("data/movies.json"),
    true
);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Películas</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            margin:40px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th, td{
            border:1px solid #ddd;
            padding:10px;
            text-align:left;
        }

        th{
            background:#f4f4f4;
        }

        img{
            width:80px;
        }
    </style>
</head>
<body>

<h1>Listado de Películas</h1>

<p>
    Bienvenido <?= $_SESSION['usuario_nombre'] ?>
</p>

<a href="logout.php">Cerrar sesión</a>

<br><br>

<table>
    <thead>
        <tr>
            <th>Poster</th>
            <th>Título</th>
            <th>Año</th>
            <th>Género</th>
            <th>Calificación</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach ($movies as $movie): ?>

        <tr>

            <td>
                <img
                    src="<?= $movie['poster'] ?>"
                    alt="<?= $movie['title'] ?>"
                >
            </td>

            <td><?= $movie['title'] ?></td>

            <td><?= $movie['year'] ?></td>

            <td>
                <?= implode(', ', $movie['genre']) ?>
            </td>

            <td><?= $movie['rating'] ?></td>

        </tr>

    <?php endforeach; ?>

    </tbody>
</table>

</body>
</html>