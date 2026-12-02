<?php
include "Cuenta.php";

$numero = isset($_POST["numero"]) ? $_POST["numero"] : "1001";
$titular = isset($_POST["titular"]) ? $_POST["titular"] : "Juan Perez";
$saldo = isset($_POST["saldo"]) ? (float)$_POST["saldo"] : 500000;
$tipo = isset($_POST["tipo"]) ? $_POST["tipo"] : "Ahorros";
$mensaje = "";

if (isset($_POST["accion"])) {
    $cuenta = new Cuenta($numero, $titular, $saldo, $tipo);
    $valor = isset($_POST["valor"]) ? (float)$_POST["valor"] : 0;

    if ($_POST["accion"] == "ingresar") {
        $mensaje = $cuenta->ingresarDinero($valor);
    } elseif ($_POST["accion"] == "retirar") {
        $mensaje = $cuenta->retirarDinero($valor);
    } elseif ($_POST["accion"] == "factura") {
        $mensaje = $cuenta->pagarFactura($valor);
    } elseif ($_POST["accion"] == "transferir") {
        $otra = new Cuenta("2002", "Maria Lopez", 200000, "Ahorros");
        $mensaje = $cuenta->transferir($valor, $otra);
    }
    $saldo = $cuenta->saldo;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cuenta bancaria</title>
</head>
<body>
    <h1>Cuenta bancaria</h1>
    <p>Este ejercicio usa una cuenta de ejemplo para probar las operaciones.</p>
    <p><strong>Numero:</strong> <?php echo htmlspecialchars($numero); ?></p>
    <p><strong>Titular:</strong> <?php echo htmlspecialchars($titular); ?></p>
    <p><strong>Tipo:</strong> <?php echo htmlspecialchars($tipo); ?></p>
    <p><strong>Saldo actual:</strong> $<?php echo number_format($saldo, 0, ',', '.'); ?></p>

    <?php if ($mensaje != "") { echo "<p>" . htmlspecialchars($mensaje) . "</p>"; } ?>

    <h2>Realizar una operacion</h2>
    <form method="POST" action="index.php">
        <input type="hidden" name="numero" value="<?php echo htmlspecialchars($numero); ?>">
        <input type="hidden" name="titular" value="<?php echo htmlspecialchars($titular); ?>">
        <input type="hidden" name="saldo" value="<?php echo htmlspecialchars($saldo); ?>">
        <input type="hidden" name="tipo" value="<?php echo htmlspecialchars($tipo); ?>">

        Valor: <input type="number" name="valor" min="1" required><br><br>
        <button type="submit" name="accion" value="ingresar">Ingresar dinero</button>
        <button type="submit" name="accion" value="retirar">Retirar dinero</button>
        <button type="submit" name="accion" value="factura">Pagar factura</button>
        <button type="submit" name="accion" value="transferir">Transferir a Maria</button>
    </form>
    <p><a href="index.php">Reiniciar ejemplo</a></p>
</body>
</html>
