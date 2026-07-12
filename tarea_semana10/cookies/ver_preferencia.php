<?php

$nombre = $_COOKIE["nombre_usuario"] ?? "";
$tema = $_COOKIE["tema_usuario"] ?? "";
$mensaje = $_GET["mensaje"] ?? "";

$temaPermitido = in_array(
    $tema,
    ["claro", "oscuro", "azul"],
    true
);

if (!$temaPermitido) {
    $tema = "claro";
}

$nombresTemas = [
    "claro" => "Tema claro",
    "oscuro" => "Tema oscuro",
    "azul" => "Tema azul"
];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Preferencia guardada</title>

    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body class="tema-<?= htmlspecialchars($tema) ?>">

    <main class="contenedor">

        <section class="tarjeta">

            <h1>Preferencia guardada</h1>

            <?php if ($mensaje !== ""): ?>

                <div class="mensaje exito">
                    <?= htmlspecialchars($mensaje) ?>
                </div>

            <?php endif; ?>

            <?php if ($nombre !== "" && isset($_COOKIE["tema_usuario"])): ?>

                <div class="detalle-preferencia">

                    <p>
                        <strong>Usuario:</strong>
                        <?= htmlspecialchars($nombre) ?>
                    </p>

                    <p>
                        <strong>Preferencia visual:</strong>
                        <?= htmlspecialchars($nombresTemas[$tema]) ?>
                    </p>

                </div>

                <div class="acciones">

                    <a href="index.php" class="boton">
                        Cambiar preferencia
                    </a>

                    <a href="eliminar_cookie.php" class="boton boton-peligro">
                        Eliminar cookies
                    </a>

                    <a href="../index.php" class="boton boton-volver">
                        Volver al menú
                    </a>

                </div>

            <?php else: ?>

                <div class="mensaje informacion">
                    No existen preferencias guardadas actualmente.
                </div>

                <div class="acciones">

                    <a href="index.php" class="boton">
                        Registrar preferencia
                    </a>

                    <a href="../index.php" class="boton boton-volver">
                        Volver al menú
                    </a>

                </div>

            <?php endif; ?>

        </section>

    </main>

</body>

</html>