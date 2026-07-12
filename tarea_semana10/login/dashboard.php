<?php

session_start();

if (
    !isset($_SESSION["usuario_autenticado"]) ||
    $_SESSION["usuario_autenticado"] !== true
) {
    header(
        "Location: login.php?" .
        http_build_query([
            "mensaje" => "Acceso denegado. Debe iniciar sesión para entrar al dashboard.",
            "tipo" => "error"
        ])
    );

    exit;
}

$usuario = $_SESSION["nombre_usuario"] ?? "Usuario";
$horaAcceso = $_SESSION["hora_acceso"] ?? "No disponible";

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard protegido</title>

    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <main class="contenedor">

        <section class="tarjeta">

            <div class="encabezado-dashboard">

                <span class="estado-acceso">
                    Sesión activa
                </span>

                <h1>Dashboard protegido</h1>

                <p class="descripcion">
                    Esta página solo puede visualizarse cuando existe una sesión autenticada.
                </p>

            </div>

            <div class="panel-dashboard">

                <div class="avatar-usuario">
                    <?= strtoupper(substr($usuario, 0, 1)) ?>
                </div>

                <div class="informacion-usuario">

                    <p class="bienvenida-dashboard">
                        Bienvenido,
                        <strong><?= htmlspecialchars($usuario) ?></strong>
                    </p>

                    <p>
                        <strong>Hora de acceso:</strong>
                        <?= htmlspecialchars($horaAcceso) ?>
                    </p>

                    <p>
                        La sesión permite mantener su autenticación mientras navega por las páginas protegidas.
                    </p>

                </div>

            </div>

            <div class="contenido-protegido">

                <h2>Contenido privado</h2>

                <p>
                    Este contenido no puede visualizarse sin iniciar sesión correctamente.
                    Si un usuario intenta acceder directamente a esta página, será enviado al formulario de acceso.
                </p>

            </div>

            <div class="acciones">

                <a href="dashboard.php" class="boton">
                    Recargar dashboard
                </a>

                <a href="logout.php" class="boton boton-peligro">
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