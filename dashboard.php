<?php

session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>Bienvenido <?php echo $_SESSION['usuario_nombre']; ?></h1>

<a href="logout.php">Cerrar sesión</a>

</body>
</html>