<?php

session_start();

if (
    !isset($_SESSION["sesion_iniciada"]) ||
    $_SESSION["sesion_iniciada"] !== true ||
    !isset($_SESSION["nombre_visitante"])
) {
    header(
        "Location: index.php?" .
        http_build_query([
            "mensaje" => "Debe iniciar una sesión para ingresar al panel.",
            "tipo" => "error"
        ])
    );

    exit;
}

if (!isset($_SESSION["contador_visitas"])) {
    $_SESSION["contador_visitas"] = 0;
}

$_SESSION["contador_visitas"]++;

$nombre = $_SESSION["nombre_visitante"];
$contadorVisitas = $_SESSION["contador_visitas"];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel de sesión</title>

    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <main class="contenedor">

        <section class="tarjeta">

            <h1>Panel de navegación</h1>

            <div class="panel-sesion">

                <p class="saludo-sesion">
                    Bienvenido,
                    <strong><?= htmlspecialchars($nombre) ?></strong>
                </p>

                <p>
                    Esta información se encuentra almacenada temporalmente en una sesión de PHP.
                </p>

                <div class="contador-visitas">

                    <span class="numero-visitas">
                        <?= $contadorVisitas ?>
                    </span>

                    <span>
                        <?php if ($contadorVisitas === 1): ?>
                            visita durante la sesión actual
                        <?php else: ?>
                            visitas durante la sesión actual
                        <?php endif; ?>
                    </span>

                </div>

            </div>

            <div class="acciones">

                <a href="panel.php" class="boton">
                    Recargar y contar visita
                </a>

                <a href="cerrar_sesion.php" class="boton boton-peligro">
                    Cerrar sesión
                </a>

                <a href="../index.php" class="boton boton-volver">
                    Volver al menú
                </a>

            </div>

        </section>

    </main>

</body>

</html>