<?php

setcookie(
    "nombre_usuario",
    "",
    [
        "expires" => time() - 3600,
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax"
    ]
);

setcookie(
    "tema_usuario",
    "",
    [
        "expires" => time() - 3600,
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax"
    ]
);

header(
    "Location: index.php?" .
    http_build_query([
        "mensaje" => "Las cookies fueron eliminadas correctamente.",
        "tipo" => "exito"
    ])
);

exit;