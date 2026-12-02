<?php
class Cuenta {
    public $numero;
    public $titular;
    public $saldo;
    public $tipo;

    public function __construct($numero, $titular, $saldo, $tipo) {
        $this->numero = $numero;
        $this->titular = $titular;
        $this->saldo = $saldo;
        $this->tipo = $tipo;
    }

    public function ingresarDinero($valor) {
        if ($valor > 0) {
            $this->saldo += $valor;
            return "Dinero ingresado correctamente.";
        }
        return "El valor debe ser mayor que cero.";
    }

    public function retirarDinero($valor) {
        if ($valor <= 0) {
            return "El valor debe ser mayor que cero.";
        }
        if ($valor > $this->saldo) {
            return "No hay saldo suficiente.";
        }
        $this->saldo -= $valor;
        return "Retiro realizado correctamente.";
    }

    public function pagarFactura($valor) {
        return $this->retirarDinero($valor);
    }

    public function transferir($valor, $otraCuenta) {
        if ($valor <= 0) {
            return "El valor debe ser mayor que cero.";
        }
        if ($valor > $this->saldo) {
            return "No hay saldo suficiente para transferir.";
        }
        $this->saldo -= $valor;
        $otraCuenta->saldo += $valor;
        return "Transferencia realizada correctamente.";
    }
}
?>
