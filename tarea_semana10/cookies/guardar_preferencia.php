<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$nombre = trim($_POST["nombre"] ?? "");
$tema = trim($_POST["tema"] ?? "");

$temasPermitidos = ["claro", "oscuro", "azul"];

if ($nombre === "" || $tema === "") {
    header(
        "Location: index.php?" .
        http_build_query([
            "mensaje" => "Todos los campos son obligatorios.",
            "tipo" => "error"
        ])
    );

    exit;
}

if (!in_array($tema, $temasPermitidos, true)) {
    header(
        "Location: index.php?" .
        http_build_query([
            "mensaje" => "La preferencia seleccionada no es válida.",
            "tipo" => "error"
        ])
    );

    exit;
}

$duracion = time() + (60 * 60 * 24 * 7);

setcookie(
    "nombre_usuario",
    $nombre,
    [
        "expires" => $duracion,
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax"
    ]
);

setcookie(
    "tema_usuario",
    $tema,
    [
        "expires" => $duracion,
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax"
    ]
);

header(
    "Location: ver_preferencia.php?" .
    http_build_query([
        "mensaje" => "Preferencia guardada correctamente."
    ])
);

exit;