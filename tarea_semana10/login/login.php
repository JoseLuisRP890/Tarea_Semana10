<?php

session_start();

if (isset($_SESSION["usuario_autenticado"]) && $_SESSION["usuario_autenticado"] === true) {
    header("Location: dashboard.php");
    exit;
}

$mensaje = $_GET["mensaje"] ?? "";
$tipo = $_GET["tipo"] ?? "";

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inicio de sesión</title>

    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <main class="contenedor">

        <section class="tarjeta">

            <h1>Inicio de sesión</h1>

            <p class="descripcion">
                Ingrese sus credenciales para acceder a la página protegida.
            </p>

            <?php if ($mensaje !== ""): ?>

                <div class="mensaje <?= htmlspecialchars($tipo) ?>">
                    <?= htmlspecialchars($mensaje) ?>
                </div>

            <?php endif; ?>

            <form action="validar.php" method="POST">

                <div class="grupo-formulario">

                    <label for="usuario">Usuario</label>

                    <input
                        type="text"
                        id="usuario"
                        name="usuario"
                        placeholder="Ingrese su usuario"
                        maxlength="50"
                        autocomplete="username"
                        required>

                </div>

                <div class="grupo-formulario">

                    <label for="contrasena">Contraseña</label>

                    <input
                        type="password"
                        id="contrasena"
                        name="contrasena"
                        placeholder="Ingrese su contraseña"
                        maxlength="100"
                        autocomplete="current-password"
                        required>

                </div>

                <div class="credenciales-prueba">

                    <p>
                        <strong>Credenciales de prueba</strong>
                    </p>

                    <p>
                        Usuario: <code>admin</code>
                    </p>

                    <p>
                        Contraseña: <code>12345</code>
                    </p>

                </div>

                <div class="acciones">

                    <button type="submit" class="boton">
                        Iniciar sesión
                    </button>

                    <a href="dashboard.php" class="boton boton-secundario">
                        Probar página protegida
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