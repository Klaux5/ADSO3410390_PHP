<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de empleado</title>
</head>
<body>
    <h1>Formulario de empleado</h1>
    <form action="procesardatos.php" method="POST">
        Nombre: <input type="text" name="nombre" required><br><br>
        Sueldo: <input type="number" name="sueldo" min="0" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Fecha de nacimiento: <input type="date" name="fechaNacimiento" required><br><br>
        Peso (kg): <input type="number" name="peso" step="0.1" min="0" required><br><br>
        Altura (metros): <input type="number" name="altura" step="0.01" min="0" required><br><br>
        <button type="submit">Enviar datos</button>
    </form>
</body>
</html>
