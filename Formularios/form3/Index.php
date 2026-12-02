<!DOCTYPE html>
<html lang="en">
<head>
    <title>Formulario 1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <form id="form1" action="process.php" method="post">
            <h2>Usuario</h2>
            <div class="campo">
                <label for="txtNombre">Nombre</label>
                <input type="text" name="txtNombre" id="txtNombre">
            </div>
        </form>
        <div class="campo">
            <label for="txtTipoEstudio">Tipo de estudio</label>
            <div class="radio-container">
                <div class="radio-group">
                    <input type="radio" name="txtTipoEstudio" value="Estudios primarios" class="custom-radio">
                    <span>Estudios Primarios</span>
                    </div>
                    <div class="radio-group">
                        <input type="radio" name="txtTipoEstudio" value="Estudios secundarios" class="custom-radio">
                        <span>Estudios secundarios</span>
                    </div>
                    <div class="radio-group">
                        <input type="radio" name="txtTipoEstudio" value="Posgrado" class="custom-radio">
                        <span>Posgrado</span>
                    </div>
                    <div class="radio-group">
                        <input type="radio" name="txtTipoEstudio" value="No tiene estudios" class="custom-radio">
                        <span>No tiene estudios</span>
                    </div>
                </div>
                                <div class="check-group">
                    <input type="checkbox" name="txtVoleibol">
                    <span>Voleibol</span>
                </div>
            </div> <!-- Cierre de .check-container -->
        </div> <!-- Cierre de .campo (Deportes) -->

        <!-- Botón de enviar (faltaba en la imagen) -->
        <button type="submit">Enviar</button>

    </form>
</main>
</body>
</html>
            </div>
            <button type="submit">Enviar</button>
        </form>
    </main>
</body>
</html>