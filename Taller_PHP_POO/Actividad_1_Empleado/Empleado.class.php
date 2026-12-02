<?php
class Empleado {
    public $nombre;
    public $sueldo;
    public $email;
    public $fechaNacimiento;
    public $peso;
    public $altura;

    // Este metodo guarda los datos del empleado.
    public function inicializar($nombre, $sueldo, $email, $fechaNacimiento, $peso, $altura) {
        $this->nombre = $nombre;
        $this->sueldo = $sueldo;
        $this->email = $email;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->peso = $peso;
        $this->altura = $altura;
    }

    // Metodo privado para revisar si debe pagar impuestos.
    private function debePagarImpuestos($sueldo) {
        if ($sueldo > 2000000) {
            return true;
        } else {
            return false;
        }
    }

    public function imprimir() {
        echo "<h2>Datos del empleado</h2>";
        echo "Nombre: " . htmlspecialchars($this->nombre) . "<br>";
        echo "Sueldo: $" . number_format($this->sueldo, 0, ',', '.') . "<br>";

        if ($this->debePagarImpuestos($this->sueldo)) {
            echo "Debe pagar impuestos.<br>";
        } else {
            echo "No debe pagar impuestos.<br>";
        }

        $fecha = new DateTime($this->fechaNacimiento);
        $hoy = new DateTime();
        $edad = $hoy->diff($fecha)->y;

        echo "Edad: " . $edad . " años<br>";

        if ($edad >= 18) {
            echo "Puede votar.<br>";
        } else {
            echo "No puede votar.<br>";
        }

        echo "Email: " . htmlspecialchars($this->email) . "<br>";
        echo "Peso: " . htmlspecialchars($this->peso) . " kg<br>";
        echo "Altura: " . htmlspecialchars($this->altura) . " m<br>";
    }
}
?>
