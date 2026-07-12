<?php

$mensaje = $_GET["mensaje"] ?? "";
$tipo = $_GET["tipo"] ?? "";

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Preferencias con cookies</title>

    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <main class="contenedor">

        <section class="tarjeta">

            <h1>Preferencia de usuario</h1>

            <p class="descripcion">
                Ingrese su nombre y seleccione una preferencia visual para guardarla mediante cookies.
            </p>

            <?php if ($mensaje !== ""): ?>

                <div class="mensaje <?= htmlspecialchars($tipo) ?>">
                    <?= htmlspecialchars($mensaje) ?>
                </div>

            <?php endif; ?>

            <form action="guardar_preferencia.php" method="POST">

                <div class="grupo-formulario">

                    <label for="nombre">Nombre del usuario</label>

                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        placeholder="Ingrese su nombre"
                        maxlength="100"
                        required>

                </div>

                <div class="grupo-formulario">

                    <label for="tema">Tema visual</label>

                    <select id="tema" name="tema" required>

                        <option value="">Seleccione una opción</option>
                        <option value="claro">Tema claro</option>
                        <option value="oscuro">Tema oscuro</option>
                        <option value="azul">Tema azul</option>

                    </select>

                </div>

                <div class="acciones">

                    <button type="submit" class="boton">
                        Guardar preferencia
                    </button>

                    <a href="ver_preferencia.php" class="boton boton-secundario">
                        Ver preferencia
                    </a>

                    <a href="../index.php" class="boton boton-volver">
                        Volver al menú
                    </a>

                </div>

            </form>

        </section>

    </main>

</body>

</html>