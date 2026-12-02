<?php
include "Empleado.class.php";

$empleado = new Empleado();

$empleado->inicializar(
    $_POST["nombre"],
    $_POST["sueldo"],
    $_POST["email"],
    $_POST["fechaNacimiento"],
    $_POST["peso"],
    $_POST["altura"]
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <?php
    $empleado->imprimir();
    ?>
    <br>
    <a href="index.php">Volver</a>
</body>
</html>
