<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$nombre = trim($_POST["nombre"] ?? "");

if ($nombre === "") {
    header(
        "Location: index.php?" .
        http_build_query([
            "mensaje" => "Debe ingresar un nombre.",
            "tipo" => "error"
        ])
    );

    exit;
}

$_SESSION["nombre_visitante"] = $nombre;
$_SESSION["contador_visitas"] = 0;
$_SESSION["sesion_iniciada"] = true;

header("Location: panel.php");
exit;