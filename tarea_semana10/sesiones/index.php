<?php

$mensaje = $_GET["mensaje"] ?? "";
$tipo = $_GET["tipo"] ?? "";

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sesiones en PHP</title>

    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <main class="contenedor">

        <section class="tarjeta">

            <h1>Registro temporal de navegación</h1>

            <p class="descripcion">
                Ingrese su nombre para iniciar una sesión y registrar sus visitas durante la navegación.
            </p>

            <?php if ($mensaje !== ""): ?>

                <div class="mensaje <?= htmlspecialchars($tipo) ?>">
                    <?= htmlspecialchars($mensaje) ?>
                </div>

            <?php endif; ?>

            <form action="iniciar_sesion.php" method="POST">

                <div class="grupo-formulario">

                    <label for="nombre">Nombre del visitante</label>

                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        placeholder="Ingrese su nombre"
                        maxlength="100"
                        required>

                </div>

                <div class="acciones">

                    <button type="submit" class="boton">
                        Iniciar sesión
                    </button>

                    <a href="panel.php" class="boton boton-secundario">
                        Ir al panel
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