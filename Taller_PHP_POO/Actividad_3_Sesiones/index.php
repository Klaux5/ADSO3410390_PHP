<?php
session_start();
include "Cuenta.php";

if (!isset($_SESSION["cuentas"])) {
    $_SESSION["cuentas"] = array();
}

$mensaje = "";

// Crear una cuenta y guardarla en el vector de la sesion.
if (isset($_POST["crear"])) {
    $numero = trim($_POST["numero"]);
    $titular = trim($_POST["titular"]);
    $saldo = (float)$_POST["saldo"];
    $tipo = $_POST["tipo"];

    if ($numero != "" && $titular != "" && $saldo >= 0) {
        $_SESSION["cuentas"][] = new Cuenta($numero, $titular, $saldo, $tipo);
        $mensaje = "Cuenta creada correctamente.";
    } else {
        $mensaje = "Revise los datos de la cuenta.";
    }
}

// Realizar una operacion sobre una cuenta guardada.
if (isset($_POST["operar"])) {
    $indice = (int)$_POST["indice"];
    $valor = (float)$_POST["valor"];

    if (isset($_SESSION["cuentas"][$indice])) {
        $cuenta = $_SESSION["cuentas"][$indice];

        if ($_POST["accion"] == "ingresar") {
            $mensaje = $cuenta->ingresarDinero($valor);
        } elseif ($_POST["accion"] == "retirar") {
            $mensaje = $cuenta->retirarDinero($valor);
        } elseif ($_POST["accion"] == "factura") {
            $mensaje = $cuenta->pagarFactura($valor);
        } elseif ($_POST["accion"] == "transferir") {
            // Se transfiere a la siguiente cuenta disponible.
            $destino = ($indice == 0) ? 1 : 0;
            if (isset($_SESSION["cuentas"][$destino])) {
                $mensaje = $cuenta->transferir($valor, $_SESSION["cuentas"][$destino]);
            } else {
                $mensaje = "Debe crear otra cuenta para hacer la transferencia.";
            }
        }
    } else {
        $mensaje = "No se encontro la cuenta.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cuentas con sesiones</title>
</head>
<body>
    <h1>Cuentas bancarias con sesiones</h1>
    <?php if ($mensaje != "") { echo "<p><strong>" . htmlspecialchars($mensaje) . "</strong></p>"; } ?>

    <h2>Crear cuenta</h2>
    <form method="POST" action="index.php">
        Numero de cuenta: <input type="text" name="numero" required><br><br>
        Nombre del titular: <input type="text" name="titular" required><br><br>
        Saldo inicial: <input type="number" name="saldo" min="0" required><br><br>
        Tipo:
        <select name="tipo">
            <option value="Ahorros">Ahorros</option>
            <option value="Corriente">Corriente</option>
        </select><br><br>
        <button type="submit" name="crear">Crear cuenta</button>
    </form>

    <h2>Cuentas registradas</h2>
    <?php if (count($_SESSION["cuentas"]) == 0) { ?>
        <p>No hay cuentas registradas.</p>
    <?php } ?>

    <?php foreach ($_SESSION["cuentas"] as $i => $cuenta) { ?>
        <hr>
        <p><strong>Numero:</strong> <?php echo htmlspecialchars($cuenta->numero); ?></p>
        <p><strong>Titular:</strong> <?php echo htmlspecialchars($cuenta->titular); ?></p>
        <p><strong>Tipo:</strong> <?php echo htmlspecialchars($cuenta->tipo); ?></p>
        <p><strong>Saldo:</strong> $<?php echo number_format($cuenta->saldo, 0, ',', '.'); ?></p>

        <form method="POST" action="index.php">
            <input type="hidden" name="indice" value="<?php echo $i; ?>">
            Valor: <input type="number" name="valor" min="1" required>
            <select name="accion">
                <option value="ingresar">Ingresar dinero</option>
                <option value="retirar">Retirar dinero</option>
                <option value="factura">Pagar factura</option>
                <option value="transferir">Transferir a otra cuenta</option>
            </select>
            <button type="submit" name="operar">Realizar</button>
        </form>
    <?php } ?>

    <br>
    <form method="POST" action="reiniciar.php">
        <button type="submit">Borrar cuentas de la sesion</button>
    </form>
</body>
</html>
