<?php

date_default_timezone_set("America/Bogota");

// Datos de ejemplo para los ejercicios 2 al 5
$a = 5;
$b = "Hola";
$c = 5.7;
$d = true;

// Datos de ejemplo para el ejercicio 6
$nombres = ["Ana", "Juan", "Pedro", "Maria", "Esteban", "Luis", "Jose", "Alejandro"];

// Datos de ejemplo para el ejercicio 7
$ropa = [
    "Camisa" => 48,
    "Pantalon" => 75,
    "Chaqueta" => 26,
    "Gorra" => 35,
    "Camiseta" => 45,
    "Medias" => 22,
    "Correa" => 17,
    "Zapatos" => 15
];

// Ejercicios 8, 9, 10 y 11
$cadena = "Devuelve una parte del string definida por los parametros start y length.";
$frase = "El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA.";
$textoArreglo = "Rosa*Juan*Pedro*Jose";
$textoVocales = "PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.";

// Datos que ingresa la persona en el formulario (ejercicios 12 al 20)
$nombre = trim($_POST["nombre"] ?? "David Ramirez");
$email = trim($_POST["email"] ?? "david@gmail.com");
$peso = $_POST["peso"] ?? "65";
$nombreBuscado = trim($_POST["nombre_buscar"] ?? $nombre);

$listaNombres = ["Ana", "Juan", "Pedro", "Maria", "Esteban", "Luis", "Jose", "Alejandro"];

function h($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taller de funciones PHP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 25px auto; max-width: 900px; padding: 0 18px; line-height: 1.5; }
        h1 { color: #b40a0a; }
        h2 { margin-top: 28px; color: #491919; font-size: 20px; }
        .resultado { background: #a7c0da; padding: 12px; border-radius: 6px; }
        form { background: #1e5892; padding: 15px; border-radius: 6px; }
        input { padding: 8px; margin: 5px 0 12px; max-width: 100%; }
        button { padding: 9px 15px; cursor: pointer; }
        code { overflow-wrap: anywhere; }

    </style>
</head>
<body>
<h1>Taller de funciones PHP</h1>

<h2>1. Mostrar fecha y hora en diferentes formatos</h2>
<div class="resultado">
    <?php
    echo "Formato normal: " . date("Y-m-d H:i:s") . "<br>";
    echo "Día/mes/año: " . date("d/m/Y") . "<br>";
    echo "Hora: " . date("h:i:s A") . "<br>";
    echo "Día de la semana: " . date("l");
    ?>
</div>

<h2>2. Tipo de dato con gettype()</h2>
<div class="resultado">
    <?php
    echo "\$a = $a: " . gettype($a) . "<br>";
    echo "\$b = $b: " . gettype($b) . "<br>";
    echo "\$c = $c: " . gettype($c) . "<br>";
    echo "\$d = " . ($d ? "true" : "false") . ": " . gettype($d);
    ?>
</div>

<h2>3. Comprobar isset(\$b)</h2>
<div class="resultado">
    <?php echo isset($b) ? "La variable \$b está definida." : "La variable \$b no está definida."; ?>
</div>

<h2>4. Aplicar unset() y volver a comprobar isset(\$b)</h2>
<div class="resultado">
    <?php
    unset($b);
    echo isset($b) ? "La variable \$b está definida." : "La variable \$b ya no está definida.";
    ?>
</div>

<h2>5. Comprobar empty(\$c)</h2>
<div class="resultado">
    <?php echo empty($c) ? "La variable \$c está vacía." : "La variable \$c no está vacía."; ?>
</div>

<h2>6. Arreglo escalar y funciones sort() y rsort()</h2>
<div class="resultado">
    <?php
    echo "Arreglo original: " . implode(", ", $nombres) . "<br>";
    sort($nombres);
    echo "Con sort() (orden ascendente): " . implode(", ", $nombres) . "<br>";
    rsort($nombres);
    echo "Con rsort() (orden descendente): " . implode(", ", $nombres);
    ?>
</div>

<h2>7. Arreglo asociativo y funciones ksort() y krsort()</h2>
<div class="resultado">
    <?php
    echo "Arreglo original:<br>";
    foreach ($ropa as $prenda => $cantidad) {
        echo h($prenda) . ": " . $cantidad . "<br>";
    }

    ksort($ropa);
    echo "<br>Con ksort() (claves en orden ascendente):<br>";
    foreach ($ropa as $prenda => $cantidad) {
        echo h($prenda) . ": " . $cantidad . "<br>";
    }

    krsort($ropa);
    echo "<br>Con krsort() (claves en orden descendente):<br>";
    foreach ($ropa as $prenda => $cantidad) {
        echo h($prenda) . ": " . $cantidad . "<br>";
    }
    ?>
</div>

<h2>8. Extraer una parte de un string</h2>
<div class="resultado">
    <?php
    $inicio = strpos($cadena, "definida");
    $subcadena = substr($cadena, $inicio, strlen("definida por los parametros"));
    echo "Subcadena: " . h($subcadena);
    ?>
</div>

<h2>9. Cantidad de caracteres de una frase</h2>
<div class="resultado">
    <?php
    // mb_strlen cuenta caracteres correctamente cuando hay tildes y otros caracteres UTF-8.
    echo "Cantidad de caracteres: " . mb_strlen($frase, "UTF-8");
    ?>
</div>

<h2>10. Convertir un string en un arreglo con explode()</h2>
<div class="resultado">
    <?php
    $personas = explode("*", $textoArreglo);
    print_r($personas);
    ?>
</div>

<h2>11. Cambiar vocales minúsculas por mayúsculas</h2>
<div class="resultado">
    <?php
    $textoCambiado = str_replace(
        ["a", "e", "i", "o", "u"],
        ["A", "E", "I", "O", "U"],
        $textoVocales
    );
    echo h($textoCambiado);
    ?>
</div>

<h2>Datos para los ejercicios 12 al 20</h2>
<form method="post">
    <label>Nombre:
        <input type="text" name="nombre" value="<?php echo h($nombre); ?>" required>
    </label><br>

    <label>Correo electrónico:
        <input type="email" name="email" value="<?php echo h($email); ?>" required>
    </label><br>

    <label>Peso (kg):
        <input type="number" name="peso" min="0" step="0.1" value="<?php echo h($peso); ?>" required>
    </label><br>

    <label>Nombre para buscar en el vector:
        <input type="text" name="nombre_buscar" value="<?php echo h($nombreBuscado); ?>">
    </label><br>

    <button type="submit">Mostrar resultados</button>
</form>

<h2>12. Mostrar el nombre con mayúscula inicial</h2>
<div class="resultado">
    <?php echo h(mb_convert_case(mb_strtolower($nombre, "UTF-8"), MB_CASE_TITLE, "UTF-8")); ?>
</div>

<h2>13. Mostrar el email en minúscula</h2>
<div class="resultado">
    <?php echo h(strtolower($email)); ?>
</div>

<h2>14. Mostrar cuántas letras tiene el nombre</h2>
<div class="resultado">
    <?php echo mb_strlen($nombre, "UTF-8"); ?>
</div>

<h2>15. Mostrar el nombre del correo sin @ ni dominio</h2>
<div class="resultado">
    <?php
    $usuarioCorreo = strstr($email, "@", true);
    echo h($usuarioCorreo === false ? "El correo no tiene @." : $usuarioCorreo);
    ?>
</div>

<h2>16. Reemplazar a por @, e por 3 e i por 1</h2>
<div class="resultado">
    <?php
    $nombreReemplazado = str_replace(["a", "e", "i"], ["@", "3", "1"], $nombre);
    echo h($nombreReemplazado);
    ?>
</div>

<h2>17. Mostrar la posición de @ en el email</h2>
<div class="resultado">
    <?php
    $posicionArroba = strpos($email, "@");
    echo $posicionArroba === false ? "El correo no contiene @." : "La posición de @ es: " . $posicionArroba;
    ?>
</div>

<h2>18. Mostrar la raíz cuadrada del peso</h2>
<div class="resultado">
    <?php
    echo is_numeric($peso) && $peso >= 0 ? sqrt((float)$peso) : "Ingrese un peso válido.";
    ?>
</div>

<h2>19. Mostrar los últimos 4 caracteres del nombre</h2>
<div class="resultado">
    <?php echo h(mb_substr($nombre, -4, null, "UTF-8")); ?>
</div>

<h2>20. Buscar si un nombre existe en un vector</h2>
<div class="resultado">
    <?php
    $existe = false;
    foreach ($listaNombres as $persona) {
        if (mb_strtolower($persona, "UTF-8") == mb_strtolower($nombreBuscado, "UTF-8")) {
            $existe = true;
        }
    }

    echo $existe
        ? "El nombre " . h($nombreBuscado) . " sí existe en el vector."
        : "El nombre " . h($nombreBuscado) . " no existe en el vector.";

    echo "<br><br>Nombres del vector: " . h(implode(", ", $listaNombres));
    ?>
</div>

</body>
</html>
